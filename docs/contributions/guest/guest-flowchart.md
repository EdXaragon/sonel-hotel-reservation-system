# Guest Reservation Report Flowchart

```mermaid
flowchart TD
    A([Start]) --> B[Receive Guest ID]
    B --> C[Retrieve Guest Reservations]
    C --> D[Select Reservation Status]
    D --> E[Count Total Reservations]
    E --> F[Count Each Reservation Status]
    F --> G[Build Summary Report]
    G --> H[Return Reservation Summary]
    H --> I([End])
```
