<?php

declare(strict_types=1);

use App\Enums\CommentRelationTypes;
use App\Enums\FileRelationTypes;
use App\Models\CarControls;
use App\Models\Comments;
use App\Models\Files;
use App\Models\Invoices;
use App\Models\Orders;
use App\Models\Tickets;
use App\Models\VisitsSchedule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->string('attribute')->nullable();
            $table->text('original_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('relation')->nullable();
            $table->unsignedBigInteger('relation_id')->nullable();
            $table->string('action')->nullable(); // 'added', 'removed', 'updated'
            $table->unsignedBigInteger('user_id')->nullable();
            $table->ipAddress()->nullable();
            $table->json('message')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->index(['model_type', 'model_id']);
            $table->index(['relation', 'relation_id']);
            $table->index('action');
            $table->index('created_at');
        });

        $this->updateFiles(Orders::class, FileRelationTypes::ORDER);
        $this->updateFiles(Tickets::class, FileRelationTypes::TICKET);
        $this->updateFiles(CarControls::class, FileRelationTypes::CAR_CONTROL);
        $this->updateFiles(VisitsSchedule::class, FileRelationTypes::VISIT);
        $this->updateFiles(Invoices::class, FileRelationTypes::INVOICE);

        $this->updateComments(Orders::class, CommentRelationTypes::ORDERS);
        $this->updateComments(Tickets::class, CommentRelationTypes::TICKETS);
        $this->updateComments(CarControls::class, CommentRelationTypes::CAR_CONTROLS);
        $this->updateComments(VisitsSchedule::class, CommentRelationTypes::VISITS);
        $this->updateComments(Files::class, CommentRelationTypes::FILES);
    }

    private function updateFiles(string $class, string $relationType): void
    {
        Files::query()->whereIn('relation_type', [
            $class,
            getClassName($class),
            $relationType,
            strtolower($relationType),
            strtolower(getClassName($class)),
        ])->each(function (Files $file) use ($relationType, $class) {
            $file->update(
                [
                    'relation_type' => $class,
                ]
            );
        });
    }

    private function updateComments(string $class, string $relationType): void
    {
        Comments::query()->whereIn('relation_type', [
            $class,
            getClassName($class),
            $relationType,
            strtolower($relationType),
            strtolower(getClassName($class)),
        ])->each(function (Comments $file) use ($relationType, $class) {
            $file->update(
                [
                    'relation_type' => $class,
                ]
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
