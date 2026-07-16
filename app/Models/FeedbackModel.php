<?php

namespace App\Models;

use CodeIgniter\Model;

class FeedbackModel extends Model
{
    protected $table            = 'feedbacks';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'email', 'message'];
    
    protected $useTimestamps    = false;
}