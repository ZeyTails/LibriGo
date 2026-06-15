# Loan

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Loan {
  +id: bigint
  +user_id: bigint
  +book_id: bigint
  +order_id: bigint
  +review_id: bigint
  +status: enum
  +starts_at: datetime
  +pickup_at: datetime
  +due_at: datetime
  +returned_at: datetime
  +late_days: int
  +late_fee: int
  +renewals_count: int
  +delivery_method: string
  +pickup_location: string
  +contact_name: string
}

@enduml
```
