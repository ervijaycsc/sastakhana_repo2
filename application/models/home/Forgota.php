<?php
class Forgota extends CI_Model {

	 public function get_updatePassword($email,$password){

  $data = array(

  'password' => $password

  );

  $this->db->where('email',$email);
  return $this->db->update('admin',$data);


 }
   public function get_customer_email($email){

        $query = $this->db->get_where('admin',array('email' => $email));
        return $query->first_row();
       }
}
?>