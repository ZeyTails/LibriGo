# BookView

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class BookView {
  +id: bigint
  +book_id: bigint
  +user_id: bigint
  +session_id: string
  +viewed_on: date
  +viewed_at: datetime
}

class Book
class User

BookView "0..*" --> "1" Book : book
BookView "0..*" --> "0..1" User : user
@enduml
```
