# 🚀 Helpdesk Ticketing System (Laravel 12 + AWS)

## 📌 Overview

This project is a production-style Helpdesk Ticketing System built with
**Laravel 12** and integrated with multiple AWS services to demonstrate
real-world backend architecture.

It includes:

-   Ticket creation and workflow management
-   File uploads to AWS S3 (private + signed URLs)
-   Email notifications via AWS SES
-   Background job processing via AWS SQS
-   Dead Letter Queue (DLQ) configuration
-   Scheduled reminder jobs
-   CloudWatch monitoring setup
-   Failure tracking with Laravel failed_jobs

This project showcases cloud-native architecture suitable for production
environments.

------------------------------------------------------------------------

# 🏗 Architecture Overview

User → Laravel Application\
→ MySQL Database\
→ AWS S3 (Private File Storage)\
→ AWS SQS (Queue Processing)\
→ Queue Worker\
→ AWS SES (Email Notifications)\
→ Admin User

------------------------------------------------------------------------

# ☁️ AWS Services Used

## 1️⃣ Amazon S3

Used for secure file storage.

-   Bucket is private
-   Files accessed via temporary signed URLs
-   No public exposure
-   Secure per-request access

## 2️⃣ Amazon SES

Used for sending transactional emails.

-   SMTP integration with Laravel
-   Sandbox mode configured
-   Verified identities required
-   Emails sent for:
    -   High priority ticket creation
    -   Scheduled high priority open ticket reminders

## 3️⃣ Amazon SQS

Used for asynchronous background job processing.

-   Standard Queue: `helpdesk-queue`
-   Dead Letter Queue: `helpdesk-queue-dlq`
-   Max Receive Count: 3
-   Used for:
    -   Email notifications
    -   Scheduled reminder jobs

## 4️⃣ Dead Letter Queue (DLQ)

Configured to move failed messages after 3 receive attempts.

This ensures: - No infinite retry loops - Production-safe failure
handling - Debug visibility

## 5️⃣ CloudWatch

Configured for: - Monitoring SQS metrics - DLQ message count alarms -
Production alerting setup

------------------------------------------------------------------------

# 📂 Key Features

## High Priority Ticket Reminder System

A scheduled job runs periodically to:

-   Count HIGH priority tickets with OPEN status
-   Compare with previously stored count
-   Send reminder email only if count changes
-   Store:
    -   `last_sent_at`
    -   `last_high_priority_count`

Prevents admin spam.

------------------------------------------------------------------------

# 🧠 Smart Reminder Logic

Database table:

    ticket_reminder_meta

Stores: - last_sent_at - last_high_priority_count

Logic: - If count unchanged → do nothing - If count changed → send
reminder - Update timestamp + count

------------------------------------------------------------------------

# 🔁 Queue Configuration

`.env` configuration:

    QUEUE_CONNECTION=sqs
    AWS_DEFAULT_REGION=eu-west-2
    SQS_PREFIX=https://sqs.eu-west-2.amazonaws.com/{account-id}
    SQS_QUEUE=helpdesk-queue

Worker command:

    php artisan queue:work

Scheduler command (local):

    php artisan schedule:work

------------------------------------------------------------------------

# 📊 Failure Handling

Laravel Failed Jobs:

    php artisan queue:failed
    php artisan queue:retry all

SQS DLQ monitors messages that exceed max retries.

------------------------------------------------------------------------

# 🛠 Running Locally

1.  Start Docker

2.  Run migrations:

        php artisan migrate

3.  Start scheduler:

        php artisan schedule:work

4.  Start queue worker:

        php artisan queue:work

------------------------------------------------------------------------

# 🎯 Production Considerations

-   Use EC2 + IAM Role instead of access keys
-   Configure CloudWatch alarms for:
    -   DLQ \> 0
    -   High queue depth
-   Run queue workers via Supervisor or systemd
-   Move out of SES sandbox
-   Implement proper SPF/DKIM domain authentication

------------------------------------------------------------------------

# 📌 What This Demonstrates

-   Cloud-native Laravel architecture
-   Asynchronous job processing
-   Secure file handling
-   Production-safe failure handling
-   Monitoring and observability
-   Real-world AWS integration

------------------------------------------------------------------------

# 👨‍💻 Author

Built as a backend cloud architecture learning project integrating
Laravel and AWS services.
