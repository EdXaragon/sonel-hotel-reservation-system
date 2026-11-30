
# Admin Module Contribution

## Contribution Title
Admin Room Report Utility

## Objective
To provide a reusable report utility that summarizes hotel room records according to their current status.

## File Created
- `app/Reports/AdminRoomReport.php`

## Main Functions
- Retrieves room records from the existing Room model.
- Counts the total number of rooms.
- Counts available rooms.
- Counts occupied rooms.
- Counts rooms that need cleaning.
- Counts rooms under maintenance.

## Room Statuses Used
- available
- occupied
- needs_cleaning
- under_maintenance

## Unit Testing
Test file:
`tests/Unit/Reports/AdminRoomReportTest.php`

Test coverage:
1. Verifies room counts for each status.
2. Verifies that an empty room collection returns zero counts.

## Test Result
- 2 tests passed
- 10 assertions passed

## Scope and Limitation
This is a standalone report utility. It does not add a new page to the existing website and is not connected to the Admin dashboard or routes.

No existing controllers, models, routes, views, migrations, or database tables were modified.
