<?php
if (!function_exists('getCourseById')) {
    function getCourseById(mysqli $conn, int $course_id) {
        $sql = "SELECT * FROM courses WHERE id = $course_id LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}
