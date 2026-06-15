# User

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class User {
  +id: bigint
  +first_name: string
  +last_name: string
  +username: string
  +email: string
  +phone: string
  +status: string
  +gender: string
  +role: string
  +registered_at: datetime
  +last_login: datetime
  +email_verified_at: datetime
}

@enduml
```
