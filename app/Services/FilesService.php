<?php

declare(strict_types=1);

namespace App\Services;

use App\Clients\Fractal\Client;
use App\Clients\Fractal\Response\ExtractOrderResponse;
use App\DataObjects\OrderScanResult;
use App\Enums\FileRelationTypes;
use App\Enums\FileStorageTypes;
use App\Enums\FileTypes;
use App\Enums\OrderTypes;
use App\Models\ClientBranches;
use App\Models\Companies;
use App\Models\Files;
use App\Models\User;
use App\Repositories\AuditLogsRepository;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use App\Repositories\FilesRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Sentry;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Throwable;
use ZipArchive;
use iio\libmergepdf\Merger;

class FilesService
{
    public function __construct(
        protected FilesRepository $filesRepository,
        protected ClientsRepository $clientsRepository,
        protected ClientBranchesRepository $branchRepository,
        protected VisitsScheduleRepository $visitsRepository,
        protected Serializer $serializer,
        protected int $attempts = 0,
    ) {
    }

    protected function extractOrder(string $path, string $filename): ExtractOrderResponse
    {
        /** @var Client $fractalClient */
        $fractalClient = app(Client::class);
        $this->attempts++;

        /** @var ExtractOrderResponse $respnonse */
        return $fractalClient->extractOrder($path, $filename);
    }

    public function scanOrderPdf(Files $file): OrderScanResult
    {
        try {
            $response = $this->extractOrder($file->getPath(), $file->getName());
            $respOrderNumber = $response->getOrderNumber();
            $orderNumberParts = explode('/', $respOrderNumber);

            $orderNumber = null;

            if (isset($orderNumberParts[0])) {
                $orderNumber = trim($orderNumberParts[0]);
            }

            $client = $this->clientsRepository->findByName('Lidl');
            $branch = $this->branchRepository->findByNumber($response->getBranch());

            if ($branch instanceof ClientBranches === false) {
                $branch = $this->branchRepository->findByNumber($response->getBranch1());
            }

            $cumulative = $response->getCumulativeOrder();
            $visitDate = $response->getVisitDate();

            if (empty($visitDate) && $this->attempts < 3) {
                $response = $this->extractOrder($file->getPath(), $file->getName());
            }

            if (Carbon::parse($visitDate)->isValid() === false) {
                $visitDate = $response->getVisitDate1();

                if (Carbon::parse($visitDate)->isValid() === false) {
                    $visitDate = null;
                }
            }

            if (!empty($cumulative)) {
                $type = OrderTypes::CUMULATIVE;
            } else {
                $type = OrderTypes::REGULAR;
            }

            if (!empty($response->getMail())) {
                Validator::make(
                    ['email' => $response->getMail()],
                    ['email' => 'required|email:rfc,strict'],
                    validationMessages()
                )->validate();
            }

            if (!empty($orderNumber)) {
                $orderNumber = preg_replace('/\D/', '', $orderNumber);
            } else {
                $orderNumber = null;
            }

            $result = new OrderScanResult(
                orderNumber: $orderNumber,
                branch: $branch,
                client: $client,
                type: $type,
                visitDate: $visitDate,
                note: $response->getNote(),
                clientNotificationMail: $response->getMail(),
                error: $branch === null || $client === null,
                errorMessage: ($branch === null || $client === null) ? 'Branch or client not found' : null,
            );

            $logMessage = $this->serializer->serialize(
                $response,
                JsonEncoder::FORMAT,
                [AbstractObjectNormalizer::SKIP_NULL_VALUES => true]
            );

            $messageParams = [
                'data' => json_decode($logMessage, true),
            ];
        } catch (Throwable $e) {
            Sentry::captureException($e);

            $logMessage = $e->getMessage();
            $result = new OrderScanResult(
                error: true,
                errorMessage: $logMessage,
            );
        }

        /** @var AuditLogsRepository $auditLogsRepository */
        $auditLogsRepository = app(AuditLogsRepository::class);
        $auditLogsRepository->createFileScanAuditLog(
            modelType: Files::class,
            modelId: $file->getId(),
            message: $logMessage,
            messageParams: $messageParams ?? null
        );

        $file->setScanAttempts(($file->getScanAttempts() ?? 0) + 1);
        $file->save();

        $this->attempts = 0;

        return $result;
    }

    public function storeFiles(
        int $relationId,
        ?string $relationType = null,
        ?string $status = null,
        ?string $fileType = null,
        array $filesList = [],
        ?Carbon $date = null
    ): array {
        $relationClass = FileRelationTypes::getClassByRelationType($relationType);

        if (!$relationClass) {
            throw new InvalidArgumentException("Invalid relation type: {$relationType}");
        }

        if ($fileType === null) {
            $fileType = $this->getFileTypeByRelationType($relationType);
        }

        $failedFiles = [];
        $urls = [];
        $files = [];

        foreach ($filesList as $index => $photo) {
            try {
                $file = $this->filesRepository->getFileFromBase64($photo);
                $uuid = Str::uuid()->toString();
                $filename = $uuid . '.' . $file->extension();

                // Upload to S3
                Storage::disk('s3')->put(
                    'public/' . $fileType . '/' . $filename,
                    file_get_contents($file->getPathname()),
                    'public'
                );

                $savedFile = $this->filesRepository->create(
                    [
                        'uuid' => $uuid,
                        'name' => $filename,
                        'user_id' => Auth::user()?->getId() ?? User::first()->getId(),
                        'company_id' => Auth::user()?->activeCompany?->getId() ?? Companies::first()->getId(),
                        'type' => $fileType,
                        'relation_id' => $relationId,
                        'relation_type' => $relationClass,
                        'extension' => $file->extension(),
                        'order_status' => $status,
                        'status' => 'uploaded',
                        'storage_type' => FileStorageTypes::S3,
                    ]
                );

                $thubnailCreateResult = $this->filesRepository->createThumbnail($savedFile);
                $savedFile->setHasThumbnail((int) $thubnailCreateResult);
                $savedFile->save();

                $urls[] = $savedFile->getUrl();

                $files[] = [
                    'id' => $savedFile->getId(),
                    'url' => $savedFile->getUrl(),
                    'thumbnail_url' => $savedFile->getFullThumbnailUrl(),
                ];
            } catch (Throwable $e) {
                Sentry::captureException($e);

                $failedFiles[] = [
                    'index' => $index,
                    'message' => $e->getMessage(),
                ];
            }
        }

        if (!empty($failedFiles)) {
            return [
                'upload_status' => 'failed',
                'failed_files' => $failedFiles,
            ];
        }

        return [
            'upload_status' => 'success',
            'urls' => $urls,
            'files' => $files,
        ];
    }

    public function getFileTypeByRelationType(string $relationType): string
    {
        return match ($relationType) {
            FileRelationTypes::ORDER => FileTypes::ORDER_VISIT,
            FileRelationTypes::VISIT => FileTypes::VISIT,
            FileRelationTypes::CAR_CONTROL => FileTypes::CAR_CONTROL,
            FileRelationTypes::SHIFT => FileTypes::SHIFT,
            default => throw new InvalidArgumentException("Unsupported relation type: {$relationType}")
        };
    }

    public function createZipArchive(array $fileIds): array
    {
        if (empty($fileIds)) {
            throw new InvalidArgumentException('No files provided');
        }

        $files = $this->filesRepository->findMultiple($fileIds);

        if ($files->isEmpty()) {
            throw new InvalidArgumentException('No valid files found');
        }

        $zipUuid = Str::uuid()->toString();
        $zipName = 'files_' . date('Y-m-d_H-i-s') . '_' . $zipUuid . '.zip';
        $tempZipPath = sys_get_temp_dir() . '/' . $zipName;

        $zip = new ZipArchive();
        if ($zip->open($tempZipPath, ZipArchive::CREATE) !== true) {
            throw new RuntimeException('Cannot create ZIP archive');
        }

        $addedFiles = 0;
        $fileNames = [];

        foreach ($files as $file) {
            $fileContent = $this->getFileContent($file);

            if ($fileContent === null) {
                continue;
            }

            $fileName = $file->getName();
            $originalName = pathinfo($fileName, PATHINFO_FILENAME);
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);

            $counter = 1;
            while (in_array($fileName, $fileNames)) {
                $fileName = $originalName . '_' . $counter . '.' . $extension;
                $counter++;
            }
            $fileNames[] = $fileName;

            $zip->addFromString($fileName, $fileContent);
            $addedFiles++;
        }

        $zip->close();

        if ($addedFiles === 0) {
            unlink($tempZipPath);
            throw new RuntimeException('No files could be added to archive');
        }

        $s3ZipPath = 'public/temp_zips/' . $zipName;
        Storage::disk('s3')->put(
            $s3ZipPath,
            file_get_contents($tempZipPath),
            'public'
        );

        unlink($tempZipPath);
        $zipUrl = Storage::disk('s3')->url($s3ZipPath);

        return [
            'url' => $zipUrl,
            'name' => $zipName,
            'files_count' => $addedFiles,
        ];
    }

    protected function getFileContent(Files $file): ?string
    {
        try {
            if ($file->getStorageType() === FileStorageTypes::S3) {
                $filePath = 'public/' . $file->getType() . '/' . $file->getUuid() . '.' . $file->getExtension();

                if (!Storage::disk('s3')->exists($filePath)) {
                    return null;
                }

                return Storage::disk('s3')->get($filePath);
            } else {
                $filePath = $file->getPath();
                if (!file_exists($filePath)) {
                    return null;
                }

                return file_get_contents($filePath);
            }
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Merge multiple PDF files into a single PDF
     *
     * @param Files[] $files Array of Files models to merge
     *
     * @throws RuntimeException
     */
    public function mergePdfFiles(array $files): string
    {
        $tempPath = $this->ensureTemporaryDirectory();
        $merger = new Merger();
        $tempFiles = [];

        foreach ($files as $file) {
            if (!$file instanceof Files || !$file->isPdf()) {
                continue;
            }

            $tempFile = $this->savePdfToTemp($file, $tempPath);
            if (!$tempFile) {
                continue;
            }

            $tempFiles[] = $tempFile;
            $decompressedFile = $this->tryDecompressPdf($tempFile) ?? $tempFile;
            $merger->addFile($decompressedFile);
        }

        if (empty($tempFiles)) {
            throw new RuntimeException('No valid PDF files to merge');
        }

        $outputPath = $tempPath . '/combined_' . time() . '.pdf';
        file_put_contents($outputPath, $merger->merge());

        $this->cleanupTempFiles($tempFiles);

        return $outputPath;
    }

    /**
     * Ensure temporary directory exists and is writable
     */
    private function ensureTemporaryDirectory(): string
    {
        $tempPath = storage_path('app/temp/print-orders');

        if (!file_exists($tempPath) && !mkdir($tempPath, 0755, true)) {
            throw new RuntimeException('Failed to create temporary directory');
        }

        if (!is_writable($tempPath)) {
            chmod($tempPath, 0755);
            if (!is_writable($tempPath)) {
                throw new RuntimeException('Temporary directory is not writable');
            }
        }

        return $tempPath;
    }

    /**
     * Save PDF file to temporary location
     */
    private function savePdfToTemp(Files $file, string $tempPath): ?string
    {
        try {
            $tempFile = $tempPath . '/' . $file->getUuid() . '.' . $file->getExtension();

            if ($file->getStorageType() === FileStorageTypes::S3) {
                $s3Path = 'public/' . $file->getType() . '/' . $file->getUuid() . '.' . $file->getExtension();
                $contents = Storage::disk('s3')->get($s3Path);

                if (empty($contents)) {
                    return null;
                }

                file_put_contents($tempFile, $contents);
            } else {
                $localPath = $file->getPath();
                if (!file_exists($localPath)) {
                    return null;
                }

                copy($localPath, $tempFile);
            }

            return file_exists($tempFile) && filesize($tempFile) > 0 ? $tempFile : null;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Clean up temporary files after merging
     */
    private function cleanupTempFiles(array $tempFiles): void
    {
        foreach ($tempFiles as $tempFile) {
            @unlink($tempFile);
            @unlink(dirname($tempFile) . '/decompressed_' . basename($tempFile));
        }
    }

    /**
     * Try to decompress PDF using ghostscript if available
     */
    private function tryDecompressPdf(string $inputFile): ?string
    {
        try {
            exec('which gs', $output, $returnCode);
            if ($returnCode !== 0) {
                return null;
            }

            $outputFile = dirname($inputFile) . '/decompressed_' . basename($inputFile);
            $command = sprintf(
                'gs -dNOPAUSE -dBATCH -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/prepress -sOutputFile=%s %s 2>&1',
                escapeshellarg($outputFile),
                escapeshellarg($inputFile)
            );

            exec($command, $output, $returnCode);

            return ($returnCode === 0 && file_exists($outputFile) && filesize($outputFile) > 0) ? $outputFile : null;
        } catch (Throwable) {
            return null;
        }
    }
}