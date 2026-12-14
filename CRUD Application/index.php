<?php 
// 1. Database Connection Configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "hnotes"; 

// 2. Connect to the Database
$conn = mysqli_connect($servername, $username, $password, $database); 
if (!$conn){ 
    die("Sorry, connection failed: " . mysqli_connect_error());
} 

$insert = false;
$update = false;
$delete = false;
$error = false;

// 3. Process DELETE Request (via GET parameter)
if (isset($_GET['delete'])) {
    $srNo = $_GET['delete'];
    $sql = "DELETE FROM `notes` WHERE `srNo` = $srNo";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $delete = true;
    } else {
        $error = mysqli_error($conn);
    }
}

// 4. Process POST Request (Insert or Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    if (isset($_POST['snoEdit'])) {
        // Update existing note
        $srNo = $_POST['snoEdit'];
        $title = $_POST['titleEdit'] ?? '';
        $desc = $_POST['descEdit'] ?? '';

        $sql = "UPDATE `notes` SET `title` = '$title', `description` = '$desc' WHERE `notes`.`srNo` = $srNo";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $update = true;
        } else {
            $error = mysqli_error($conn);
        }
    } else {
        // Insert new note
        $title = $_POST['title'] ?? '';
        $desc = $_POST['desc'] ?? ''; 

        if (!empty($title) && !empty($desc)) {
            $sql = "INSERT INTO `notes` (`title`, `description`) VALUES ('$title', '$desc');";
            $result = mysqli_query($conn, $sql);
            if ($result) { 
                $insert = true;
            } else { 
                $error = mysqli_error($conn);
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap 4.4.1 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">

    <title>hNotes - Notes taking made easy</title>
  </head>
  <body>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editModalLabel">Edit this Note</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="/CRUD Application/index.php" method="POST">
            <div class="modal-body">
                <input type="hidden" name="snoEdit" id="snoEdit">
                <div class="form-group">
                    <label for="titleEdit">Note Title</label>
                    <input type="text" class="form-control" id="titleEdit" name="titleEdit" required>
                </div>

                <div class="form-group">
                    <label for="descEdit">Note Description</label>
                    <textarea class="form-control" id="descEdit" name="descEdit" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer d-block mr-auto">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="navbar-brand" href="#">hNotes</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact Us</a>
          </li>
        </ul>
        <form class="form-inline my-2 my-lg-0">
          <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
      </div>
    </nav>

    <!-- Success & Error Alert Banners -->
    <?php
    if($insert){
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your note has been inserted successfully.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>';
    }
    if($update){
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your note has been updated successfully.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>';
    }
    if($delete){
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your note has been deleted successfully.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>';
    }
    if($error){
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> Action failed: ' . $error . '
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>';
    }
    ?>

    <!-- Add Note Container -->
    <div class="container my-4">
      <h2>Add a Note to hNotes</h2>
      <form action="/CRUD Application/index.php" method="POST">
        <div class="form-group">
          <label for="title">Note Title</label>
          <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp" required>
        </div>

        <div class="form-group">
          <label for="desc">Note Description</label>
          <textarea class="form-control" id="desc" name="desc" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Note</button>
      </form>
    </div>

    <!-- Notes Data Table Container -->
    <div class="container my-4">
      <table class="table" id="myTable">
        <thead>
          <tr>
            <th scope="col">S.No</th>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php 
              $sql = "SELECT * FROM `notes`";
              $result = mysqli_query($conn, $sql);
              $sno = 0;
              while($row = mysqli_fetch_assoc($result)){
                $sno = $sno + 1;
                echo "<tr>
                        <th scope='row'>" . $sno . "</th>
                        <td>" . htmlspecialchars($row['title']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                        <td> 
                            <button class='edit btn btn-sm btn-primary' id='" . $row['srNo'] . "'>Edit</button> 
                            <button class='delete btn btn-sm btn-danger' id='d" . $row['srNo'] . "'>Delete</button>
                          </td>
                      </tr>";
              }
            ?>
        </tbody>
      </table>
    </div>

    <!-- JavaScript Dependencies -->
    <!-- 1. Full jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>

    <!-- 2. Popper.js and Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHAEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

    <!-- 3. DataTables JS -->
    <script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>

    <!-- 4. DataTables Initialization -->
    <script>
      $(document).ready( function () {
          $('#myTable').DataTable();
      } );
    </script>

    <!-- 5. Edit and Delete Event Handlers -->
    <script>
      // Handle Edit Button Clicks
      edits = document.getElementsByClassName('edit');
      Array.from(edits).forEach((element) => {
        element.addEventListener("click", (e) => {
          tr = e.target.parentNode.parentNode;
          title = tr.getElementsByTagName("td")[0].innerText;
          description = tr.getElementsByTagName("td")[1].innerText;
          
          titleEdit.value = title;
          descEdit.value = description;
          snoEdit.value = e.target.id;
          
          $('#editModal').modal('toggle');
        })
      })

      // Handle Delete Button Clicks
      deletes = document.getElementsByClassName('delete');
      Array.from(deletes).forEach((element) => {
        element.addEventListener("click", (e) => {
          sno = e.target.id.substr(1);

          if (confirm("Are you sure you want to delete this note?")) {
            window.location = `/CRUD Application/index.php?delete=${sno}`;
          }
        })
      })
    </script>
  </body>
</html>