<?php
if (session_status() == PHP_SESSION_NONE) {
	session_start();
}
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					$_SESSION['message'] = "Registration successful! Please login.";
					$_SESSION['status'] = '200';
					header("Location: ../login.php");
					exit;
				} else {
					$_SESSION['message'] = "An error occurred with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
					exit;
				}
			} else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
				exit;
			}
		} else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
			exit;
		}
	} else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
		exit;
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			$_SESSION['message'] = "Login successful!";
			$_SESSION['status'] = '200';
			header("Location: ../index.php");
			exit;
		} else {
			$_SESSION['message'] = "Email/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
			exit;
		}
	} else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
		exit;
	}
}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	$_SESSION['message'] = "You have been logged out successfully";
	$_SESSION['status'] = '200';
	header("Location: ../index.php");
	exit;
}

if (isset($_POST['insertArticleBtn'])) {
	$title = htmlspecialchars(trim($_POST['title']));
	$description = htmlspecialchars(trim($_POST['description']));
	$author_id = $_SESSION['user_id'];

	if (!empty($title) && !empty($description)) {
		if ($articleObj->createArticle($title, $description, $author_id)) {
			$_SESSION['message'] = "Article submitted successfully! Waiting for admin approval.";
			$_SESSION['status'] = '200';
			header("Location: ../index.php");
			exit;
		} else {
			$_SESSION['message'] = "Failed to submit article. Please try again.";
			$_SESSION['status'] = '400';
			header("Location: ../index.php");
			exit;
		}
	} else {
		$_SESSION['message'] = "Please fill in both title and content fields";
		$_SESSION['status'] = '400';
		header("Location: ../index.php");
		exit;
	}
}

if (isset($_POST['editArticleBtn'])) {
	$title = htmlspecialchars(trim($_POST['title']));
	$description = htmlspecialchars(trim($_POST['description']));
	$article_id = $_POST['article_id'];

	if (!empty($title) && !empty($description)) {
		$result = $articleObj->updateArticle($article_id, $title, $description);
		if ($result > 0) {
			$_SESSION['message'] = "Article updated successfully!";
			$_SESSION['status'] = '200';
			header("Location: ../articles_submitted.php");
			exit;
		} else {
			$_SESSION['message'] = "Failed to update article. Please try again.";
			$_SESSION['status'] = '400';
			header("Location: ../articles_submitted.php");
			exit;
		}
	} else {
		$_SESSION['message'] = "Please fill in both title and content fields";
		$_SESSION['status'] = '400';
		header("Location: ../articles_submitted.php");
		exit;
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	$result = $articleObj->deleteArticle($article_id);

	if ($result > 0) {
		echo "1"; // Success
	} else {
		echo "0"; // Failure
	}
	exit;
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
	// This is an AJAX request, don't redirect, just output response
	exit;
}
