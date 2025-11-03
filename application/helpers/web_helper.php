<?php
function is_logged_in()
{
	$ci = get_instance();

	// if (!$ci->session->userdata('id')) {
	// 	//redirect('session_expired');
	// 	echo '<script>document.location.href="' . BASE_AUTH . '?l=' . urlencode(base_url()) . '";</script>';
	// 	exit();
	// } else {
	// 	//jika password tidak sesuai dengan ketentuan maka harus diganti
	// 	//CEK TANGGAL MULAI MENGGUNAKAN SECURE PASSWORD
	// 	if (date('Y-m-d') >= SECURE_PASSWORD_START_DATE) {
	// 		if ($ci->session->userdata('need_change_password')) {
	// 			redirect(BASE_AUTH . '/change_password', 'refresh');
	// 		}
	// 	}
	// }

	return true;
}


function generate_uuid()
{
	return sprintf(
		'%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
		mt_rand(0, 0xffff),
		mt_rand(0, 0xffff),
		mt_rand(0, 0xffff),
		mt_rand(0, 0x0C2f) | 0x4000,
		mt_rand(0, 0x3fff) | 0x8000,
		mt_rand(0, 0x2Aff),
		mt_rand(0, 0xffD3),
		mt_rand(0, 0xff4B)
	);
}

function rupiah($angka)
{
	return number_format($angka, 2, ",", ".");
}

function tgl_indo($tanggal)
{
	$bulan = [
		1 => 'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	];
	$pecahkan = explode('-', $tanggal);

	return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
}

function set_indo_dateformat($text = '0000-00-00')
{
	$master = explode('-', $text);
	$tanggal = $master[2];
	$bulan = $master[1];
	$tahun = $master[0];

	return $tanggal . '-' . $bulan . '-' . $tahun;
}

function get_month_indo($bulan_angka)
{
	$bulan = [
		1 => 'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	];

	return $bulan[intval($bulan_angka)];
}
