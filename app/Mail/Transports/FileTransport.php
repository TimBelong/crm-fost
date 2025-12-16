<?php

namespace App\Mail\Transports;

use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

class FileTransport extends AbstractTransport
{
    protected $path;

    public function __construct($path)
    {
        $this->path = $path;

        // Ensure the directory exists
        if (!is_dir($this->path)) {
            mkdir($this->path, 0775, true);
        }

        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        // Create a unique filename for the email
        $filename = $this->path . '/' . uniqid('email_', true) . '.eml';

        // Save the email content to the file
        file_put_contents($filename, $message->toString());
    }

    public function __toString(): string
    {
        return 'file';
    }
}