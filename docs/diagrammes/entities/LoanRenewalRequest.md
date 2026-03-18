# LoanRenewalRequest

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class LoanRenewalRequest {
  +id: bigint
  +loan_id: bigint
  +user_id: bigint
  +requested_days: int
  +current_due_at: datetime
  +requested_due_at: datetime
  +reason: text
  +status: string
  +reviewed_by_user_id: bigint
  +reviewed_at: datetime
  +admin_note: text
}

class Loan
class User

LoanRenewalRequest "0..*" --> "1" Loan : loan
LoanRenewalRequest "0..*" --> "1" User : requester
LoanRenewalRequest "0..*" --> "0..1" User : reviewer
@enduml
```
