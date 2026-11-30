# Guest Module Contribution

## Contributor
Member 2 – Guest Module

## Contribution Title
Guest Reservation Report Utility

## Description
Created a standalone report utility that summarizes a guest's reservations based on their current reservation status.

The report includes:
- Total reservations
- Pending reservations
- Approved reservations
- Confirmed reservations
- Checked-in reservations
- Checked-out reservations
- Cancellation-requested reservations
- Cancelled reservations
- Rejected reservations

## Files Created
1. `app/Reports/GuestReservationReport.php`
2. `tests/Unit/Reports/GuestReservationReportTest.php`
3. `docs/contributions/guest/contribution.md`

## Testing
Created unit tests to verify:
- Reservation counts for each status.
- Correct total reservation count.
- Zero counts when no reservations are provided.

Test result: **2 tests passed, 18 assertions.**

## Scope and Limitations
This is a standalone report utility. It does not add a new page to the website or integrate with the Guest dashboard.

No existing routes, controllers, views, models, migrations, database tables, or ERD structures were modified.
