# Genre

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Genre {
  +id: bigint
  +name: string
  +genre_group_id: bigint
}

class Book
class GenreGroup

Genre "1" <-- "0..*" Book : books
Genre "0..*" --> "1" GenreGroup : group
@enduml
```
