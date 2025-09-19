<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shop Listings</title>

  <!-- Bootstrap 5 -->

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" crossorigin="anonymous" />

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    table {
      background: white;
      border-radius: 0.375rem;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    img.shop-logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
      border-radius: 6px;
    }
    .rating i {
      color: #f4c150;
      margin: 0 1px;
    }
    .rating .far {
      color: #ccc;
    }
    .review-count {
      font-size: 0.85rem;
      color: #666;
    }
    .badge {
      font-size: 0.75rem;
      margin-left: 6px;
      padding: 0.35em 0.6em;
      border-radius: 6px;
      display: inline-flex;
      align-items: center;
    }
    .badge i {
      font-size: 1rem;
    }
    .badge-platinum {
      background-color: #007bff;
      color: white;
    }
    .badge-gold {
      background-color: #ffc107;
      color: #212529;
    }
    .badge-silver {
      background-color: #6c757d;
      color: white;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <h2 class="mb-4 text-center">Shop Listings</h2>

  <!-- 🔹 Filter Form -->
  <form method="get" class="row g-3 mb-4">
    <div class="col-md-3">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <?php
        $catQry = "SELECT * FROM tbl_category";
        $catRes = $Con->query($catQry);
        while ($cat = $catRes->fetch_assoc()) {
          $selected = (isset($_GET['category']) && $_GET['category'] == $cat['category_id']) ? "selected" : "";
          echo "<option value='{$cat['category_id']}' $selected>{$cat['category_name']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-3">
      <select name="district" class="form-select" onchange="getPlace(this.value)">
        <option value="">All Districts</option>
        <?php
        $distQry = "SELECT * FROM tbl_district";
        $distRes = $Con->query($distQry);
        while ($dist = $distRes->fetch_assoc()) {
          $selected = (isset($_GET['district']) && $_GET['district'] == $dist['district_id']) ? "selected" : "";
          echo "<option value='{$dist['district_id']}' $selected>{$dist['district_name']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-3">
      <select name="place" id="sel_place" class="form-select">
        <option value="">All Places</option>
        <?php
        if (!empty($_GET['district'])) {
          $plQry = "SELECT * FROM tbl_place WHERE district_id='" . $_GET['district'] . "'";
          $plRes = $Con->query($plQry);
          while ($pl = $plRes->fetch_assoc()) {
            $selected = (isset($_GET['place']) && $_GET['place'] == $pl['place_id']) ? "selected" : "";
            echo "<option value='{$pl['place_id']}' $selected>{$pl['place_name']}</option>";
          }
        }
        ?>
      </select>
    </div>

    <div class="col-md-3">
      <input type="text" name="search" class="form-control" placeholder="Search Shop..."
             value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    </div>

    <div class="col-12 text-center">
      <button type="submit" class="btn btn-primary px-4"><i class="fa fa-search"></i> Filter</button>
      <a href="Shop.php" class="btn btn-secondary px-4"><i class="fa fa-undo"></i> Reset</a>
    </div>
  </form>
  <!-- 🔹 End Filter Form -->

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Logo</th>
          <th>Name</th>
          <th>Location</th>
          <th>Category</th>
          <th>Rating</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;

        // 🔹 Build Query with Filters
        $selQry = "SELECT * FROM tbl_shop s 
                   INNER JOIN tbl_place p ON s.place_id=p.place_id 
                   INNER JOIN tbl_district d ON p.district_id=d.district_id 
                   INNER JOIN tbl_category c ON s.category_id=c.category_id 
                   WHERE 1=1";

        if (!empty($_GET['category'])) {
          $selQry .= " AND s.category_id='" . $_GET['category'] . "'";
        }
        if (!empty($_GET['district'])) {
          $selQry .= " AND d.district_id='" . $_GET['district'] . "'";
        }
        if (!empty($_GET['place'])) {
          $selQry .= " AND p.place_id='" . $_GET['place'] . "'";
        }
        if (!empty($_GET['search'])) {
          $search = $Con->real_escape_string($_GET['search']);
          $selQry .= " AND s.shop_name LIKE '%$search%'";
        }

        $row = $Con->query($selQry);
        if ($row->num_rows > 0) {
          while ($data = $row->fetch_assoc()) {
            $i++;

            // Fetch average rating and total reviews
            $average_rating = 0;
            $total_review = 0;
            $query = "SELECT AVG(rating_count) as avg_rate, COUNT(rating_id) as count_rate 
                      FROM tbl_rating WHERE shop_id = '" . $data["shop_id"] . "'";
            $result = $Con->query($query)->fetch_assoc();
            if ($result['count_rate'] > 0) {
              $average_rating = $result['avg_rate'];
              $total_review = $result['count_rate'];
            }

            // 🔹 Badge logic with icons
            $badge = '';
            if ($average_rating >= 4.5 && $total_review >= 50) {
              $badge = '<span class="badge badge-platinum"><i class="fas fa-trophy"></i></span>';
            } elseif ($average_rating >= 4.0 && $total_review >= 20) {
              $badge = '<span class="badge badge-gold"><i class="fas fa-medal"></i></span>';
            } elseif ($average_rating >= 3.5 && $total_review >= 10) {
              $badge = '<span class="badge badge-silver"><i class="fas fa-award"></i></span>';
            }
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td>
            <img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" 
                 alt="Logo of <?php echo htmlspecialchars($data['shop_name']); ?>" class="shop-logo" />
          </td>
          <td>
            <?php echo htmlspecialchars($data['shop_name']); ?>
            <?php echo $badge; ?>
          </td>
          <td><?php echo htmlspecialchars($data['place_name'] . ', ' . $data['district_name']); ?></td>
          <td><?php echo htmlspecialchars($data['category_name']); ?></td>
          <td>
            <div class="rating d-flex justify-content-center align-items-center">
              <?php
              $full_stars = floor($average_rating);
              $decimal_part = $average_rating - $full_stars;
              for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) {
                  echo '<i class="fas fa-star"></i>';
                } elseif ($s == $full_stars + 1 && $decimal_part >= 0.25) {
                  echo '<i class="fas fa-star-half-alt"></i>';
                } else {
                  echo '<i class="far fa-star"></i>';
                }
              }
              ?>
              <span class="review-count ms-2">(<?php echo number_format($average_rating, 1) . ' / ' . $total_review . ' reviews'; ?>)</span>
            </div>
          </td>
          <td>
            <a href="ViewShop.php?id=<?php echo $data['shop_id']; ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-eye"></i> View
            </a>
          </td>
        </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='7'>No shops found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- jQuery (for AJAX) -->
<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(did) {
  $.ajax({
    url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
    success: function(html) {
      $("#sel_place").html('<option value="">All Places</option>' + html);
    }
  });
}
</script>

<!-- Bootstrap JS -->

</body>
</html>
<?php
include("Foot.php");
?>