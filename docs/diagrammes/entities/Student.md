# Student

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Student {
  +id: bigint
  +user_id: bigint
  +major: string
  +level: string
}

class User

Student "0..1" --> "1" User : user
@enduml
```
