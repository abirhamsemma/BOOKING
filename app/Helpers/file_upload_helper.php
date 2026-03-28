<?php

/**
 * Do a single file upload
 *
 * @access protected
 * @link https://codeigniter.com/userguide3/libraries/file_uploading.html
 *
 * @param  $field    Name    of the html field
 * @param  $config   Setting upload preferences
 * @return boolean
 */
function do_upload($field = null, $config = []) {
		$codeigniter_instance = &get_instance();

		if (!isset($field)) {
			show_error('ERROR: The form field name is required to do an upload.');
		}

		// DEFAULT CONFIG 
		$default_config = array(
		    'upload_path'   => './uploads/',
		    'allowed_types' => 'jpg|jpeg|png',
		    'max_size'      => '2048',
		    'encrypt_name'  => true,
		);

		$config = array_merge($default_config, $config);
		// Load and initialize the upload library
		$codeigniter_instance->load->library('upload', $config);

		// Reinitialize if there are consecutive uploads
		$codeigniter_instance->upload->initialize($config);

		if ($codeigniter_instance->upload->do_upload($field)) {
			// Returns array of containing all of the data
			// related to the file you uploaded.
			$uploaded_data = $codeigniter_instance->upload->data();

			// Return object regarding to the uploaded data
			return json_decode(json_encode(
				array_merge([
					'error' => false,
					'upload_path' => str_replace('.', '', $config['upload_path']) . $uploaded_data['file_name'],
				],
					$uploaded_data
				)
			));
		}

		// Return an error message why the upload failed
		return json_decode(json_encode([
			'error' => true,
			'message' => $codeigniter_instance->upload->display_errors('', '') . " ({$field})",
		]));
	}