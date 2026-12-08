<?php
declare (strict_types=1);

namespace App\Entity;

enum OrderStatus {
    case DRAFT;
    case PAID;
    case CANCELLED;

}


?>