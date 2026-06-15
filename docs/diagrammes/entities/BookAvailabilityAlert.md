# BookAvailabilityAlert

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class BookAvailabilityAlert {
  +id: bigint
  +book_id: bigint
  +user_id: bigint
  +notified_at: datetime
}

class Book
class User

BookAvailabilityAlert "0..*" --> "1" Book : book
BookAvailabilityAlert "0..*" --> "1" User : user
@enduml
```
