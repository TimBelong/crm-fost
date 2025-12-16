<?php

namespace App\Enums;

class NotificationTypes extends BaseEnum
{
    public const WORK_STARTED = 'work_started';
    public const WORK_FINISHED = 'work_finished';
    public const TICKET_ASSIGNED = 'ticket_created';
    public const TICKET_RESOLVED = 'ticket_resolved';
    public const SUPERVISOR_ASSIGNED = 'supervisor_assigned';
    public const TASK_REMINDER = 'task_reminder';
    public const EMPLOYEE_CREATED = 'employee_created';
    public const DUE_DATE_CHANGED = 'due_date_changed';
    public const TICKET_COMMENT_CREATED = 'comment_created';
    public const TICKET_EXPIRED = 'ticket_expired';
    public const EXTEND_TICKET_DEADLINE = 'extend_ticket_deadline';
    public const TICKET_DEADLINE_DECLINED = 'ticket_deadline_declined';
    public const TICKET_MIGRATION_TO_EMPLOYEE = 'ticket_migration_to_employee';
    public const TICKET_MIGRATION_FROM_EMPLOYEE = 'ticket_migration_from_employee';
    public const TICKET_MIGRATION_SUPERVISOR = 'ticket_migration_supervisor';
    public const TICKET_STATUS_REQUEST = 'ticket_status_request';
    public const RECURRING_TICKET_CREATED = 'recurring_ticket_created';
    public const WORK_STATUS_CHANGED = 'work_status_changed';
    public const MISSING_BRANCH_COORDINATES = 'missing_branch_coordinates';
    public const MIGRATE_FILES_TO_AWS = 'migrate_files_to_aws';

    public static $list
        = [
            self::WORK_STARTED => 'work_started',
            self::WORK_FINISHED => 'work_finished',
            self::TICKET_ASSIGNED => 'ticket_created',
            self::TICKET_RESOLVED => 'ticket_resolved',
            self::SUPERVISOR_ASSIGNED => 'supervisor_assigned',
            self::TASK_REMINDER => 'task_reminder',
            self::EMPLOYEE_CREATED => 'employee_created',
            self::DUE_DATE_CHANGED => 'due_date_changed',
            self::TICKET_COMMENT_CREATED => 'comment_created',
            self::TICKET_EXPIRED => 'ticket_expired',
            self::EXTEND_TICKET_DEADLINE => 'extend_ticket_deadline',
            self::TICKET_DEADLINE_DECLINED => 'ticket_deadline_declined',
            self::TICKET_MIGRATION_TO_EMPLOYEE => 'ticket_migration_to_employee',
            self::TICKET_MIGRATION_FROM_EMPLOYEE => 'ticket_migration_from_employee',
            self::TICKET_MIGRATION_SUPERVISOR => 'ticket_migration_supervisor',
            self::TICKET_STATUS_REQUEST => 'ticket_status_request',
            self::RECURRING_TICKET_CREATED => 'recurring_ticket_created',
            self::WORK_STATUS_CHANGED => 'work_status_changed',
            self::MISSING_BRANCH_COORDINATES => 'missing_branch_coordinates',
            self::MIGRATE_FILES_TO_AWS => 'migrate_files_to_aws',
        ];

    public static function getLabel($value)
    {
        return __($value);
    }

    public static function getTitle($value): string
    {
        return match ($value) {
            self::WORK_STARTED => __('Work started'),
            self::WORK_FINISHED => __('Work completed'),
            self::TICKET_ASSIGNED => __('Ticket created'),
            self::TICKET_RESOLVED => __('Ticket resolved'),
            self::SUPERVISOR_ASSIGNED => __('Supervisor Assigned'),
            self::TASK_REMINDER => __('Task reminder'),
            self::EMPLOYEE_CREATED => __('Employee created'),
            self::DUE_DATE_CHANGED => __('Due date changed'),
            self::TICKET_COMMENT_CREATED => __('Comment created'),
            self::TICKET_EXPIRED => __('Ticket expired'),
            self::EXTEND_TICKET_DEADLINE => __('Extend ticket deadline'),
            self::TICKET_DEADLINE_DECLINED => __('Ticket deadline declined'),
            self::TICKET_MIGRATION_TO_EMPLOYEE => __('Ticket migration to employee'),
            self::TICKET_MIGRATION_FROM_EMPLOYEE => __('Ticket migration from employee'),
            self::TICKET_MIGRATION_SUPERVISOR => __('Ticket migration supervisor'),
            self::TICKET_STATUS_REQUEST => __('Ticket status request'),
            self::RECURRING_TICKET_CREATED => __('Recurring ticket created'),
            self::MISSING_BRANCH_COORDINATES => __('Missing branch coordinates'),
            self::WORK_STATUS_CHANGED => __('Work status changed'),
            self::MIGRATE_FILES_TO_AWS => __('Migrate files to AWS S3'),
            default => __('Notification'),
        };
    }
}
