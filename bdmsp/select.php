
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Options</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			text-align: center;
		}

		h1 {
			margin-top: 50px;
		}

        .btn-container {
			display: flex;
			justify-content: center;
			margin-top: 50px;
		}

		.btn {
			padding: 20px;
			border-radius: 10px;
			font-size: 24px;
			margin: 0 20px;
			cursor: pointer;
			background-color: #2196F3;
			color: #fff;
			box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
			transition: all 0.2s ease-in-out;
		}

		.btn:hover {
			background-color: #1565C0;
		}
	</style>
</head>
<body>
	<h1>Welcome Admin <br> <br> select the following</h1>
	<div class="btn-container">
    <a href="read2.php"><button class="btn">Read</button></a>
    <a href="write.php"><button class="btn">Write</button></a>
	</div>
</body>
</html>

