declare variable $username external;
declare variable $name external;
declare variable $address external;
declare variable $gender external;
declare variable $age external;
declare variable $type external;
declare variable $interested external;

insert node 
  <volunteer type="{$type}">
    <username>{$username}</username>
    <name>{$name}</name>
    <gender>{$gender}</gender>
    <age>{$age}</age>
    <address>{$address}</address>
    <interested>{$interested}</interested>
  </volunteer>
as last into //volunteers
