<?php
//name Insherah Al zaqzouq
//ID   220231005
//Assignment (01)
//part 1

$student = array(
"stu1"=> array("name"=> "Ali" , "grade"=>70 , "Age"=>20),
"stu2"=> array("name"=> "Ahmad" , "grade"=>95 , "Age"=>26),
"stu3"=> array("name"=> "Sami" , "grade"=>87 , "Age"=>24),
"stu4"=> array("name"=> "mohamad" , "grade"=>100 , "Age"=>19),
"stu5"=> array("name"=> "yamen" , "grade"=>40 , "Age"=>22));



function CalculateStatus($grade){
	if ($grade >0 && $grade <= 100) {
	
		if ($grade >=90) {
			return "Excellent";
		}elseif ($grade >=80) {
			return "very good";
		}elseif ($grade >=70) {
			return "good";
		}elseif ($grade >=60) {
			return "accept";
		}else{
			return accept;
		}
	}

}



?>