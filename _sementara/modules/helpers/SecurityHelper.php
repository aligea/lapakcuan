<?php
class SecurityHelper{
	static function get_session_form(){

	}

	static function encrypt($plaintext){
		//-- mungkin nanti ada sisip injeksi skrip
		$result = Core::encrypt($plaintext);
		return $result;
	}

	static function decrypt($ciphertext){
		//-- mungkin nanti ada sisip injeksi skrip

		$result = Core::decrypt($ciphertext);
		return $result;
	}

	static function encrypt_doku_payment($amount, $nofak){
		$words = sha1(
			number_format($amount, 2, '.', '') . 
			$_SESSION['config']['doku']['sharedkey'].
			$nofak);
		return $words;
	}
}
?>