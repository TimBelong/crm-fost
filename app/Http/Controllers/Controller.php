<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Factory\RepositoryFactory;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Throwable;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;

    public function deleteRecord(Request $request): JsonResponse
    {
        $recordId = $request->input('recordId');
        $recordInstance = $request->input('recordInstance');

        if (empty($recordId) || empty($recordInstance)) {
            return response()->json(['success' => false, 'message' => __('Record not found')]);
        }

        $class = 'App\\Models\\' . ucfirst($recordInstance);

        /** @var Model $class */
        $record = $class::find($recordId);

        if ($record instanceof Model) {
            /** @var RepositoryFactory $factory */
            $factory = app(RepositoryFactory::class);
            $repository = $factory->build($class);

            try {
                if ($repository instanceof RepositoryInterface) {
                    $result = $repository->delete($recordId);
                } else {
                    $result = $record->delete();
                }

                if ($result) {
                    return response()->json(['success' => true, 'message' => __('Record deleted successfully')]);
                } else {
                    return response()->json(['success' => false, 'message' => __('Record deletion failed')]);
                }
            } catch (Throwable $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }

        return response()->json(['success' => false, 'message' => __('Record not found')]);
    }
}
