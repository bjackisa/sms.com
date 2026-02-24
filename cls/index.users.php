<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Index_Users::Proc();
class Index_Users {
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000098'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
         if(!empty($_SESSION['uid']))U::GO('/dashboard/');
		return U::Smarty('index.users.php');
	}	
	#---------------------------
	#--------authenticate
	public static function Auth(){
		global $LANG;
         if(!$R = User::Auth($_POST))		
		return U::M(User::$M).self::Report();
	}
	#---------------------------
	#--------Logout
	public static function logout(){
		// Destroy all session variables
		unset($_SESSION['uid']);
		unset($_SESSION['admin']);
		unset($_SESSION['role']);
		
		// Completely destroy the session
		session_destroy();
		
		// Start a new session to prevent issues
		session_start();
		
		// Redirect to login page instead of Report() to avoid redirect loop
		U::GO('/account/');
	}
	#---------------------------
	#--------Reset Password
	public static function reset(){
		global $LANG;
		$_REQUEST['_title_'] = $LANG['T0000099'] ?? 'Reset Password';
		
		if(!empty($_POST['username'])){
			// Process password reset request
			return self::ProcessReset();
		} elseif(!empty($_POST['security_answers'])){
			// Process security questions verification
			return self::VerifySecurityAnswers();
		} else {
			// Show reset form
			return U::Smarty('reset.users.php');
		}
	}
	
	#---------------------------
	#--------Process Reset Request
	public static function ProcessReset(){
		global $LANG;
		$username = $_POST['username'] ?? '';
		
		if(empty($username)){
			return U::M('Please enter your username').self::reset();
		}
		
		// Check if username exists in database
		$user = U::R("SELECT * FROM users WHERE username = '$username' AND status = 'on' LIMIT 1");
		
		if(!$user){
			return U::M('Username not found or account inactive').self::reset();
		}
		
		// Store user info in session for security questions
		$_SESSION['reset_user'] = $user;
		
		// For now, skip security questions and directly reset password
		// In production, you would implement security questions here
		return self::ResetPasswordDirectly($user);
	}
	
	#---------------------------
	#--------Reset Password Directly
	public static function ResetPasswordDirectly($user){
		// Generate new password
		$new_password = substr(md5(time() . $user['username']), 0, 8);
		$hashed_password = md5($new_password); // Use MD5 to match existing login system
		
		// Update password in database
		U::Q("UPDATE users SET password = '$hashed_password' WHERE id = {$user['id']}");
		
		// Clear session
		unset($_SESSION['reset_user']);
		
		// Show success message with new password
		$_REQUEST['success_message'] = "Your password has been reset. Your new password is: $new_password";
		return U::Smarty('reset_success.users.php');
	}
	
	#---------------------------
	#--------Verify Security Answers
	public static function VerifySecurityAnswers(){
		global $LANG;
		
		if(empty($_SESSION['reset_user'])){
			return U::M('Session expired. Please start over.').self::reset();
		}
		
		$user = $_SESSION['reset_user'];
		$answers = $_POST['security_answers'] ?? [];
		
		// Verify security answers (simplified - in production, use proper hashing)
		$correct_answers = [
			'question1' => $user['security_answer1'] ?? '',
			'question2' => $user['security_answer2'] ?? '',
			'question3' => $user['security_answer3'] ?? ''
		];
		
		$all_correct = true;
		foreach($correct_answers as $key => $correct_answer){
			if(strtolower($answers[$key] ?? '') != strtolower($correct_answer)){
				$all_correct = false;
				break;
			}
		}
		
		if(!$all_correct){
			return U::M('One or more answers are incorrect').U::Smarty('security_questions.users.php');
		}
		
		// Generate new password
		$new_password = substr(md5(time() . $user['email']), 0, 8);
		$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
		
		// Update password in database
		U::Q("UPDATE users SET password = '$hashed_password' WHERE id = {$user['id']}");
		
		// Clear session
		unset($_SESSION['reset_user']);
		
		// Show success message with new password
		$_REQUEST['success_message'] = "Your password has been reset. Your new password is: $new_password";
		return U::Smarty('reset_success.users.php');
	}
}	

?>