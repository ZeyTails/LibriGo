# PedagogicalListItem

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class PedagogicalListItem {
  +id: bigint
  +user_id: bigint
  +pedagogical_resource_id: bigint
}

class User
class PedagogicalResource

PedagogicalListItem "0..*" --> "1" User : user
PedagogicalListItem "0..*" --> "1" PedagogicalResource : pedagogicalResource
@enduml
```
