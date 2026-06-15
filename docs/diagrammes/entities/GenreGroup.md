# GenreGroup

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class GenreGroup {
  +id: bigint
  +name: string
  +slug: string
  +position: int
}

class Genre

GenreGroup "1" <-- "0..*" Genre : genres
@enduml
```
