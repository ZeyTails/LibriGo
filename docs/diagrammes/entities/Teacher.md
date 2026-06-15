# Teacher

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Teacher {
  +id: bigint
  +user_id: bigint
  +departments: json
  +specializations: json
  +matricule: string
}

class User

Teacher "0..1" --> "1" User : user
@enduml
```
