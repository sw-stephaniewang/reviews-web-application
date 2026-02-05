<?php

if ($DEBUG) {
    echo "<h1 class='text-center text-success'>defining reviewcrud...</h1>";
}

class reviewcrud
{
    // private database object
    private $db;

    // constructor to initialize private variable to the database connection
    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function getAllReviews()
    {
        try {
            $sql = "
                SELECT re.review_id,
                       re.entertainmentname,
                       re.poster_url,
                       u.givenname,
                       u.familyname
                FROM reviews re
                INNER JOIN users u ON re.user_id = u.user_id
                ORDER BY re.review_id DESC;
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // insert new review
    public function insertReview($entertainmentname, $poster_url, $user_id, $reviewtext, $rating)
    {
        try {
            $sql = "
                INSERT INTO `reviews`(`entertainmentname`, `poster_url`, `user_id`, `reviewtext`, `rating`)
                VALUES (:entertainmentname, :poster_url, :user_id, :reviewtext, :rating)
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->bindparam(':entertainmentname', $entertainmentname);
            $stmt->bindparam(':poster_url', $poster_url);
            $stmt->bindparam(':user_id', $user_id);
            $stmt->bindparam(':reviewtext', $reviewtext);
            $stmt->bindparam(':rating', $rating);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function getReviewInfo($review_id)
    {
        try {
            $sql = "
                SELECT r.*, u.givenname, u.familyname
                FROM reviews r
                INNER JOIN users u ON r.user_id = u.user_id
                WHERE r.review_id = :review_id;
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->bindparam(':review_id', $review_id);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function updateReview($review_id, $entertainmentname, $poster_url, $user_id, $reviewtext, $rating)
    {
        try {
            $sql = "
                UPDATE reviews
                SET entertainmentname = :entertainmentname,
                    poster_url = :poster_url,
                    user_id = :user_id,
                    reviewtext = :reviewtext,
                    rating = :rating
                WHERE review_id = :review_id
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->bindparam(':review_id', $review_id);
            $stmt->bindparam(':entertainmentname', $entertainmentname);
            $stmt->bindparam(':poster_url', $poster_url);
            $stmt->bindparam(':user_id', $user_id);
            $stmt->bindparam(':reviewtext', $reviewtext);
            $stmt->bindparam(':rating', $rating);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function deleteReview($review_id)
    {
        try {
            $sql = "DELETE FROM reviews WHERE review_id = :review_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindparam(':review_id', $review_id);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}

if ($DEBUG) {
    echo "<h1 class='text-center text-success'>reviewcrud defined</h1>";
}
