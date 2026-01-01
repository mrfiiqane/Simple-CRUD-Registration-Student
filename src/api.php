<?php
include 'connection.php';
header("Content-type: application/json");

// fun readAll
// fun insert
// fun update
// fun delete 

// POST  user walba o data raba wa in usoo dira post oo action ah 
$action = $_POST['action'];

// POST  http://localhost:90/php/projects/CRUDoperation/src/api.php   action=readAll  xogta  dhan
function readAll($connection)
{

  $data = array();
  $message = array();
  // read all student database 
  $query = "SELECT * FROM student";

  // excute query 
  $result = $connection->query($query);

  // success ama error 
  if ($result) {
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    $message = array("status" => true, "data" => $data);
  } else {
    $message = array("status" => false, "data" => $connection->error);
  }

  echo json_encode($message);
}

function registerstudents($connection)
{

  $studentId = $_POST['id'];
  $studentName = $_POST['name'];
  $studentClass = $_POST['class'];

  $data = array();
  // ... hel doorsoomayaasha ...
  $query = "INSERT INTO student(id, name, class) VALUES(?, ?, ?)";
  // Diyaari (Prepare) Statement-ka
  $stmt = $connection->prepare($query);
  // Ku xidh (Bind) doorsoomayaasha (s-string)
  $stmt->bind_param("sss", $studentId, $studentName, $studentClass);

  // Fulii (Execute)
  $result = $stmt->execute();

  if ($result) {
    $data = array("status" => true, "data" => "registration successfully");
    // header("location: index.php");
  } else {
    $data = array("status" => false, "data" => $connection->error);
  }
  echo json_encode($data);
  $stmt->close();
}
function readStudentInfo($connection)
{

  $data = array();
  $message = array();
  $id = $_POST['id'];
  // read all student database 
  $query = "SELECT * FROM student WHERE id = '$id'";

  // excute query 
  $result = $connection->query($query);

  // success ama error 
  if ($result) {
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    $message = array("status" => true, "data" => $data);
  } else {
    $message = array("status" => false, "data" => $connection->error);
  }

  echo json_encode($message);
}

function updatestudents($connection){
  // new values ka yimaada form
  $newId = isset($_POST['id']) ? $_POST['id'] : '';
  $oldId = isset($_POST['old_id']) ? $_POST['old_id'] : '';
  $studentName = isset($_POST['name']) ? $_POST['name'] : '';
  $studentClass = isset($_POST['class']) ? $_POST['class'] : '';

  $data = array();

  // Prepared statement: update id, name, class iyadoo WHERE ku saleysan oldId
  $query = "UPDATE student SET id = ?, name = ?, class = ? WHERE id = ?";
  $stmt = $connection->prepare($query);
  if (!$stmt) {
    $data = array("status" => false, "data" => "Prepare failed: " . $connection->error);
    echo json_encode($data);
    return;
  }

  $stmt->bind_param("ssss", $newId, $studentName, $studentClass, $oldId);
  $result = $stmt->execute();

  if ($result) {
    // hubi in rows la beddelay 
    if ($stmt->affected_rows >= 0) {
      $data = array("status" => true, "data" => "Updated successfully");
    } else {
      $data = array("status" => false, "data" => "No rows updated");
    }
  } else {
    // Haddii duplicate primary key ama qalad kale dhaco, soo celi error faahfaahsan
    $errNo = $stmt->errno;
    $errMsg = $stmt->error;
    if ($errNo == 1062) {
      // Duplicate entry
      $data = array("status" => false, "data" => "Duplicate ID: another record already uses this id.");
    } else {
      $data = array("status" => false, "data" => "SQL Error ({$errNo}): {$errMsg}");
    }
  }

  echo json_encode($data);
  $stmt->close();
}

function deletestudents($connection)
{

  $id = $_POST['id'];


  // ISTICMAAL PREPARED STATEMENTS
  $query = "DELETE from student WHERE id = ?";

  $stmt = $connection->prepare($query);

  $stmt->bind_param("s", $id);

  $result = $stmt->execute();

  if ($result) {
    $data = array("status" => true, "data" => "Delete successfully");
  } else {
    $data = array("status" => false, "data" => "SQL Error: " . $stmt->error);
  }
  echo json_encode($data);
  $stmt->close();
}

if (isset($action)) {
  $action($connection);
} else {
  echo "action is required";
}
