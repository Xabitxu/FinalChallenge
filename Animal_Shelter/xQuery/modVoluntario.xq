declare variable $username external;
declare variable $name external;
declare variable $address external;
declare variable $gender external;
declare variable $age external;
declare variable $type external;
declare variable $interested external;

let $vol := //volunteers/volunteer[username = $username]
return (
  replace value of node $vol/name with $name,
  replace value of node $vol/address with $address,
  replace value of node $vol/gender with $gender,
  replace value of node $vol/age with $age,
   replace value of node $vol/type with $type,
  replace value of node $vol/interested with $interested
)