<?php
session_start();
//submit_rating.php
include("../Connection/Connection.php");

if(isset($_POST["rating_data"]))
{
    $user_review = $Con->real_escape_string($_POST["user_review"]);
    $rating_data = (int)$_POST["rating_data"];
    $item_id = (int)$_POST["product_id"];
    $user_id = (int)$_SESSION["uid"];
    $shop_id = (int)$_POST["shop_id"];

    // Handle file upload
    $user_image = '';
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['user_image']['tmp_name'];
        $file_name = $_FILES['user_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = uniqid() . '.' . $file_ext;
            $upload_path = '../Files/Reviews/' . $new_file_name;
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $user_image = $new_file_name;
            } else {
                echo "Failed to upload image";
                exit;
            }
        } else {
            echo "Invalid file format. Only JPG, JPEG, PNG, and GIF are allowed";
            exit;
        }
    }

    $ins = "INSERT INTO tbl_productrating(user_id, productrating_count, productrating_content, productrating_datetime, item_id, productrating_image) 
            VALUES('$user_id', '$rating_data', '$user_review', NOW(), '$item_id',  '$user_image')";
    
    if($Con->query($ins))
    {
        echo "Your Review & Rating Successfully Submitted";
    }
    else
    {
        echo "Your Review & Rating Insertion Failed";
    }
}

if(isset($_POST["action"]))
{
    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;
    $review_content = array();

    $query = "
    SELECT * FROM tbl_productrating r 
    INNER JOIN tbl_user c ON c.user_id = r.user_id 
    WHERE item_id = '" . (int)$_POST["pid"] . "' 
    ORDER BY productrating_id DESC
    ";

    if($result = $Con->query($query))
    {
        $insQry = "INSERT INTO tbl_point(shop_id, user_id, point_value) 
                   VALUES('" . (int)$_POST["pid"] . "', '" . (int)$_SESSION["uid"] . "', 10)";
        $Con->query($insQry);

        while($row = $result->fetch_assoc())
        {
            $review_content[] = array(
                'user_id'      => $row["user_id"],
                'user_name'    => $row["user_name"],
                'user_review'  => $row["productrating_content"],
                'rating'       => $row["productrating_count"],
                'datetime'     => $row["productrating_datetime"],
                'user_image'   => $row["productrating_image"]
            );

            if($row["productrating_count"] == '5')
            {
                $five_star_review++;
            }

            if($row["productrating_count"] == '4')
            {
                $four_star_review++;
            }

            if($row["productrating_count"] == '3')
            {
                $three_star_review++;
            }

            if($row["productrating_count"] == '2')
            {
                $two_star_review++;
            }

            if($row["productrating_count"] == '1')
            {
                $one_star_review++;
            }

            $total_review++;

            $total_user_rating = $total_user_rating + $row["productrating_count"];
        }

        $average_rating = $total_review > 0 ? $total_user_rating / $total_review : 0;

        $output = array(
            'average_rating'    => number_format($average_rating, 1),
            'total_review'      => $total_review,
            'five_star_review'  => $five_star_review,
            'four_star_review'  => $four_star_review,
            'three_star_review' => $three_star_review,
            'two_star_review'   => $two_star_review,
            'one_star_review'   => $one_star_review,
            'review_data'       => $review_content
        );

        echo json_encode($output);
    }
}

?>