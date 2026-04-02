
<?php 
function query($sql, $data=[], $check =false){
    global $conn;
    $ketqua = false;
    
    try{
        $statement = $conn -> prepare($sql);
       
        if(!empty($data)){
            $ketqua = $statement -> execute($data);
          
        }
        else {
            $ketqua = $statement -> execute();
        }
        
    }catch(Exception $exp){
       
        echo $exp -> getMessage().'<br>';
        echo 'File: '. $exp -> getFile().'<br>';
        echo 'Line: '. $exp -> getLine();
        die();
    }

    if($check){
        return $statement;
    }

    return $ketqua;
}

// Hàm insert vào data
function insert($table, $data) {
    $key = array_keys($data);
    $columns = '`' . implode('`, `', $key) . '`';
    $placeholders = ':' . implode(',:', $key); // ":col1,:col2,..."
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    $kq = query($sql,$data);
    return $kq;
}


// Hàm Updatefunction update($table, $data, $condition = []) {
function update($table, $data, $condition = []) {    
 global $conn;
$update = '';
    foreach ($data as $key => $value) {
        $update .= $key . ' = :' . $key . ', ';
    }
    $update = rtrim($update, ', ');

    $where = '';
    $params = $data;

    if (!empty($condition)) {
        $whereParts = [];
        foreach ($condition as $key => $value) {
            $paramKey = 'cond_' . $key; // avoid param name conflicts
            $whereParts[] = $key . ' = :' . $paramKey;
            $params[$paramKey] = $value;
        }
        $where = ' WHERE ' . implode(' AND ', $whereParts);
    }

    $sql = 'UPDATE ' . $table . ' SET ' . $update . $where;

    return query($sql, $params);
}



// Hàm delete 
function delete($table, $condition = []) {
    global $conn;

    if (!empty($condition)) {
        $where = [];
        foreach ($condition as $key => $value) {
            $where[] = "$key = :$key";
        }
        $whereClause = implode(" AND ", $where);

        $sql = "DELETE FROM $table WHERE $whereClause";
        $stmt = $conn->prepare($sql);
        return $stmt->execute($condition);
    } else {
        // Không cho xóa toàn bộ nếu không có điều kiện
        return false;
    }
}


//  Lấy nhiều dòng dữ liệu
function getRaw($sql) {
    global $conn;
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Phải là fetchAll
}


// Lấy 1 dòng dữ liệu
function oneRaw ($sql){
    $kq = query($sql,'',true);
    if(is_object($kq)){
        $dataFetch = $kq -> fetch(PDO::FETCH_ASSOC);
    }
    return $dataFetch;
}


// Đếm số dòng dữ liệu
// function getRows ($sql){
//     $kq = query($sql,'',true);
//     if(!empty($kq)){
//         return $kq -> rowCount();
//     }
// }



