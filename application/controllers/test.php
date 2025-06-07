// UPDATE
public function edit($id)
{
// Load required libraries
$this->load->library('upload');
$this->load->library('form_validation');

// Get course data
$data['course'] = $this->CourseModel->get_course_by_id($id);

// Check if course exists
if (!$data['course']) {
$this->session->set_flashdata('error', 'Course not found.');
redirect('courses_admin');
return;
}

// Handle form submission
if ($this->input->post('update_course')) {

// Set form validation rules
$this->form_validation->set_rules('title', 'Course Title', 'required|trim');
$this->form_validation->set_rules('total_lessons', 'Total Lessons', 'required|numeric');
$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');

if ($this->form_validation->run() == FALSE) {
// Validation failed - reload form with errors
$this->load->view('edit_courses_admin', $data);
return;
}

// Handle thumbnail upload
$thumbnail = $data['course']->thumbnail_img; // Keep existing thumbnail by default

if (!empty($_FILES['thumbnail_img']['name'])) {
$title = $this->input->post('title');
$file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);

// Configure upload settings
$config['upload_path'] = './uploads/thumbnails/';
$config['allowed_types'] = 'jpg|jpeg|png|webp';
$config['max_size'] = 5120; // 5MB max
$config['file_name'] = $this->generate_filename_from_title($title, $file_extension);
$config['overwrite'] = TRUE;

$this->upload->initialize($config);

if ($this->upload->do_upload('thumbnail_img')) {
$uploadData = $this->upload->data();
$new_thumbnail = $uploadData['file_name'];

// Delete the old thumbnail file if it exists and is different
if (!empty($data['course']->thumbnail_img) &&
$data['course']->thumbnail_img !== $new_thumbnail &&
file_exists('./uploads/thumbnails/' . $data['course']->thumbnail_img)) {
unlink('./uploads/thumbnails/' . $data['course']->thumbnail_img);
}

$thumbnail = $new_thumbnail;
} else {
$this->session->set_flashdata('error', $this->upload->display_errors());
$this->load->view('edit_courses_admin', $data);
return;
}
}

// Handle key features checkboxes
$key_features = $this->input->post('key_features');
$key_features_json = '';
if ($key_features && is_array($key_features)) {
$key_features_json = json_encode($key_features);
}

// Prepare update data array - matching all database columns
$update_data = array(
// Basic course information
'title' => $this->input->post('title'),
'keywords' => $this->input->post('keywords') ? $this->input->post('keywords') : '',
'about_course' => $this->input->post('about_course') ? $this->input->post('about_course') : '',

// Course metrics and details
'rating' => $this->input->post('course_rating') ? $this->input->post('course_rating') : 0,
'total_lessons' => $this->input->post('total_lessons'),
'by_instructor' => $this->input->post('instructors') ? $this->input->post('instructors') : '',
'in_category' => $this->input->post('category') ? $this->input->post('category') : '',

// Learning content
'learnings' => $this->input->post('what_youll_learn') ? $this->input->post('what_youll_learn') : '',
'requirements' => '', // Not in form - keep empty or existing
'Content' => '', // Not in form - keep empty or existing

// Pricing
'selling_price' => $this->input->post('selling_price'),
'actual_price' => $this->input->post('cost') ? $this->input->post('cost') : 0,

// Media and features
'course_trailer' => $this->input->post('reference_video_link') ? $this->input->post('reference_video_link') : '',
'thumbnail_img' => $thumbnail,
'key_features' => $key_features_json,
'key_highlights' => '', // Not in form - keep empty or existing

// Status and dates
'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
'ending_date' => $this->input->post('ending_date') ? $this->input->post('ending_date') : null,
'last_updated' => date('Y-m-d H:i:s'),

// Keep existing created_at and don't update deleted_at unless specifically needed
// 'created_at' - Don't update this
// 'deleted_at' - Don't update this unless restoring/deleting
);

// Update the course
$result = $this->CourseModel->update_course($id, $update_data);

if ($result) {
$this->session->set_flashdata('success', 'Course updated successfully.');

// Debug info for key features (optional - remove in production)
if ($key_features && is_array($key_features)) {
$features_text = implode(', ', $key_features);
$this->session->set_flashdata('info', 'Updated features: ' . $features_text);
}

redirect('courses_admin');
} else {
$this->session->set_flashdata('error', 'Failed to update course.');
$this->load->view('edit_courses_admin', $data);
}
} else {
// Just loading the edit form - no POST data
$this->load->view('edit_courses_admin', $data);
}
}

// Additional helper method for better error handling
private function handle_upload_error($errors)
{
$error_messages = array(
'upload_userfile_not_set' => 'No file was uploaded.',
'upload_file_exceeds_limit' => 'The uploaded file exceeds the maximum allowed size.',
'upload_file_exceeds_form_limit' => 'The uploaded file exceeds the form limit.',
'upload_file_partial' => 'The file was only partially uploaded.',
'upload_no_temp_dir' => 'Missing a temporary folder.',
'upload_cant_write' => 'Failed to write file to disk.',
'upload_stopped_by_extension' => 'File upload stopped by extension.',
'upload_no_file_selected' => 'No file was selected for upload.',
'upload_invalid_filetype' => 'The filetype you are attempting to upload is not allowed.',
'upload_invalid_filesize' => 'The file you are attempting to upload is larger than the permitted size.',
);

foreach ($error_messages as $key => $message) {
if (strpos($errors, $key) !== false) {
return $message;
}
}

return $errors; // Return original error if no match found
}