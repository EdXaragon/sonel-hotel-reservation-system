# Staff Payment Report Flowchart

```mermaid
flowchart TD
    A[Receive payment collection] --> B[Count all payments]
    B --> C[Group payments by status]
    C --> D[Group payments by payment method]
    D --> E[Calculate total payment amount]
    E --> F[Calculate verified payment amount]
    F --> G[Return report summary]
## Description

The flowchart shows how the StaffPaymentReport utility processes payment records and produces a summary of payment counts, methods, and amounts.