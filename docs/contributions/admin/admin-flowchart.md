flowchart TD
    A([Start]) --> B[Retrieve Room Records]
    B --> C[Count Total Rooms]
    C --> D[Count Available Rooms]
    D --> E[Count Occupied Rooms]
    E --> F[Count Rooms Needing Cleaning]
    F --> G[Count Rooms Under Maintenance]
    G --> H[Generate Room Summary]
    H --> I([End])