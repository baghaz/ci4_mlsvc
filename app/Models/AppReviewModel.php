<?php

namespace App\Models;

use CodeIgniter\Model;

class AppReviewModel extends Model
{
    protected $table = 'app_reviews';
    protected $allowedFields = [
        'reviewId',
        'userName',
        'userImage',
        'content',
        'score',
        'thumbsUpCount',
        'reviewCreatedVersion',
        'at',
        'replyContent',
        'repliedAt',
        'appVersion',
        'sortOrder',
        'appId'
    ];

    public function getScoresAndThumbsUp($limit = null, $offset = null)
    {
        try {
            $builder = $this->db->table($this->table)
                                ->select('score, thumbsUpCount');
            
            if ($limit !== null) {
                $builder->limit($limit, $offset);
            }
            
            $results = $builder->get()->getResultArray();
            
            return $results;
        } catch (\Exception $e) {
            // Return empty array jika terjadi error
            return [];
        }
    }


}