<?php
setcookie('student', false, time() - 60*100000, '/');
setcookie('student_class', false, time() - 60*100000, '/');
?>
		<script>
		window.location.href='login.php';
		</script>
