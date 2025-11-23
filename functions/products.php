<?php

include 'connectdb.php';

function getAllProducts(){
    $conn = Connect();

    $query = 'SELECT * FROM product';
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function findProducts($find){
    $conn = Connect();

    $query = "SELECT * FROM product WHERE p_descript LIKE '%$find%'";
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function deleteProduct($pcode){
    $conn = Connect();

    $query = "DELETE FROM product WHERE p_code='$pcode'";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}
function addProduct($pcode, $desc, $price, $stocks){
    $conn = Connect();

    $query = "INSERT INTO product
                (p_code, p_descript, p_qoh, p_price, v_code)
                VALUES
                ('$pcode','$desc', $price,$stocks, 24288)";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}

function getCustomers(){
    $conn = Connect();

    $query = 'SELECT cus_code, CONCAT(cus_fname, " ", cus_lname) AS CustomerName,cus_areacode,cus_phone,cus_balance 
              FROM customer';
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function findCustomers($find){
    $conn = Connect();

    $query = "SELECT cus_code, CONCAT(cus_fname, ' ', cus_lname) AS CustomerName,
                     cus_areacode, cus_phone, cus_balance
              FROM customer
              WHERE cus_fname LIKE '%$find%'
                 OR cus_lname LIKE '%$find%'
                 OR CONCAT(cus_fname, ' ', cus_lname) LIKE '%$find%'";
    
    $result = $conn->query($query); 
    $data = [];
    
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    $conn->close();
    return $data;
}



function deleteCustomer($cust){
    $conn = Connect();

    $query = "DELETE FROM customer WHERE cus_code='$cust'";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}

function addCustomer($custcode, $fname, $lname, $areacode, $phone){
    $conn = Connect();

    $query = "INSERT INTO customer
                (cus_code, cus_fname, cus_lname, cus_areacode, cus_phone, cus_balance)
                VALUES
                ('$custcode','$fname', '$lname', '$areacode', '$phone', 0)";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}