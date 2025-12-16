<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Graph\MiniMailApi;
use Microsoft\Graph\Generated\Models\FileAttachment;
use Microsoft\Graph\GraphServiceClient;
use PHPUnit\Framework\TestCase;

class MiniMailApiGetPdfAttachmentsTest extends TestCase
{
    public function test_get_pdf_attachments_decodes_and_filters(): void
    {
        // Prepare a fake Graph client chain
        $fileBytes = "%PDF-1.4\n";
        $b64 = base64_encode($fileBytes);

        $full = new FileAttachment();
        $full->setName('invoice 01.PDF');
        $full->setContentType('application/pdf');
        $full->setContentBytes($b64);
        $full->setSize(strlen($fileBytes));
        $full->setId('A1');

        $listItem = new class {
            public function getName() { return 'invoice 01.PDF'; }
            public function getContentType() { return 'application/pdf'; }
            public function getId() { return 'A1'; }
            public function getSize() { return 123; }
        };

        $fake = new class($listItem, $full) extends GraphServiceClient {
            public function __construct(private $listItem, private $full) {}
            public function users() { return new class($this->listItem, $this->full) {
                public function __construct(private $listItem, private $full) {}
                public function byUserId($upn) { return new class($this->listItem, $this->full) {
                    public function __construct(private $listItem, private $full) {}
                    public function messages() { return new class($this->listItem, $this->full) {
                        public function __construct(private $listItem, private $full) {}
                        public function byMessageId($id) { return new class($this->listItem, $this->full) {
                            public function __construct(private $listItem, private $full) {}
                            public function attachments() { return new class($this->listItem, $this->full) {
                                public function __construct(private $listItem, private $full) {}
                                public function get($cfg = null) { return new class($this->listItem) {
                                    public function __construct(private $listItem) {}
                                    public function getValue() { return [$this->listItem]; }
                                }; }
                                public function byAttachmentId($id) { return new class($this->full) {
                                    public function __construct(private $full) {}
                                    public function get() { return $this->full; }
                                }; }
                            }; }
                        }; }
                    }; }
                }; }
            }; }
        };

        $api = new MiniMailApi($fake);
        $pdfs = $api->getPdfAttachments('user@example.com', 'MSG1');
        $this->assertCount(1, $pdfs);
        $this->assertSame('invoice 01.PDF', $pdfs[0]['name']);
        $this->assertSame($fileBytes, $pdfs[0]['bytes']);
        $this->assertGreaterThan(0, $pdfs[0]['size']);
    }
}
