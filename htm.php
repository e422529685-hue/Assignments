<?php
include "students.php"
?>  




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ASSIGNMENT_01</title>

</head>
<body>
	<h1>Students Table:</h1>
	<table border="3">
		<tr>
			<th>Name</th>   <th>Grade</th>  <th>Age</th>  <th>status</th>
		</tr>



		<?php
		$tot = 0;
		$max = $students[0][$grade];
		$min = $students[0][$grade];
		$pass = 0;


		foreach ($students as $student) {
			$status= CalculateStatus(student [$grade]);
			echo "<tr>";
			echo "<td> $student["name"]<td>";
			echo "<td> $student["grade"]<td>";
			echo "<td> $student["Age"]<td>";
			echo "<td> $status <td>";

			echo "</tr>"


			$tot+ =$student["grade"];
			$avg =$tot /count($students);



			if ($student["grade"] > $max) {
				$max= $student["grade"]

			}

			if ($student["grade"] < $min) {
				$min= $student["grade"]

			}


			if ($student["grade"] >= 60) {
				$pass++ ;

			}






			
		}















		?>

	</table>




	<h5>اللاحصائيات</h5>


	<p>MAX GRADE:<?PHP ECHO $max ?><p>
	<p>Min GRADE:<?PHP ECHO $mix ?><p>
	<p>AVERAGE:<?PHP ECHO $avg ?><p>
	<p>COUNT:<?PHP ECHO $pass ?><p>









</body>
</html>