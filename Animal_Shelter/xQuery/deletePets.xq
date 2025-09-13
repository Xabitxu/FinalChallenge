declare variable $code external;

let $pets := animal_shelter/pets
return (
    delete nodes $pets//dog[@code = $code],
    delete nodes $pets//cat[@code = $code]
)