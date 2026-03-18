# PhysicalBook

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class PhysicalBook {
  +id: bigint
  +book_id: bigint
  +weight_g: int
  +height_cm: decimal
  +width_cm: decimal
  +thickness_cm: decimal
  +copies_total: int
  +copies_available: int
}

class Book

PhysicalBook "0..1" --> "1" Book : book
@enduml
```
