<?php
if (!defined('ABSPATH'))
    exit;
if(!class_exists('ACCF7_Active_Campaign_Settings')){
	class ACCF7_Active_Campaign_Settings{
		public function __construct(){
	        add_filter( 'wpcf7_editor_panels', array($this, 'accf7_tab'),10,1);
	        add_action('save_post_wpcf7_contact_form', array($this, 'save_contact_form_seven_ac_settings'));
		}
		public function accf7_tab($panels){
			$panels['activecampaign-panel'] = array( 
	            'title' => __( 'Active Campaign', 'wpop-accf' ),
	            'callback' => array($this, 'accf7_tab_callback')
	        );
	        return $panels;
		}
		public function save_contact_form_seven_ac_settings($post_id){
			//fields
			update_post_meta($post_id,'accf7_fields', $_POST['accf7_fields']);
			// enable
			if(isset($_POST['accf7_enable'])){
				update_post_meta($post_id,'accf7_enable','yes');
			}else{
				update_post_meta($post_id,'accf7_enable','no');
			}
			
			// Active Compaign
			$ac['url']=isset($_POST['accf7_url']) ? trim(sanitize_text_field($_POST['accf7_url'])) : '';
			$ac['api_key']=isset($_POST['accf7_api_key']) ? trim(sanitize_text_field($_POST['accf7_api_key'])) : '';
			$ac['list_id']=isset($_POST['accf7_list_id']) ? trim(absint($_POST['accf7_list_id'])) : '';
			update_post_meta($post_id,'accf7_credentials',$ac);
			
		}
		public function accf7_tab_callback(){
			global $post;
	        $cf7=WPCF7_ContactForm::get_instance($_GET['post']);
	        $tags=$cf7->collect_mail_tags();
	        $post_id = isset($_GET['post']) ? $_GET['post'] : '';
	        echo '<h2>'.__("Active Campaign Setttings","wpop-accf").'</h2>';
	        $enable=get_post_meta($post_id,'accf7_enable',true);
	        echo '<h3><label for="accf7_enable"><input type="checkbox" name="accf7_enable" id="cf7_email_subscription" value="yes" '.(($enable=='yes')?'checked':'').'>'.__("Enable Active Campaign for this form.","wpop-accf").'</label></h3><hr>';
	        echo '<div id="accf7_enable">';

	        if(!empty($tags)){
	        	echo '<h2>'.__("Select form fields","wpop-accf").'</h2>';
	            echo '<table>';
	            $fields=get_post_meta($post_id,'accf7_fields',true);
	            // email field
	            echo '<tr><th><label for="accf7_email">'.__("Email Field*","wpop-accf").'</label></th>';
	            echo '<td><select name="accf7_fields[accf7_email]" id="accf7_email" class="widefat">';
	            echo '<option value="">'.__("Select field name for email","wpop-accf").'</option>';
	            foreach ($tags as $key => $tag) {
	                 $selected='';
	                if(isset($fields['accf7_email']) && $fields['accf7_email']==$tag)
	                    $selected='selected';

	                echo '<option value="'.esc_attr($tag).'" '.$selected.'>'.esc_attr($tag).'</option>';
	            }
	            echo '</select></td></tr>';
	            echo '<tr><td colspan="2"><p>'.__("Following fields are optional select if available in form, otherwise leave unselected. Only email field is required.","wpop-accf").'</p></td></tr>';
	           //  First name
	            echo '<tr><th><label for="accf7_first_name">'.__("First Name Field","wpop-accf").'</label></th>';
	            echo '<td><select name="accf7_fields[accf7_first_name]" id="accf7_first_name" class="widefat">';
	            echo '<option value="">'.__("Select field name for first name","wpop-accf").'</option>';
	            foreach ($tags as $key => $tag) {
	                $selected='';
	                if(isset($fields['accf7_first_name']) && $fields['accf7_first_name']==$tag)
	                    $selected='selected';

	                echo '<option value="'.esc_attr($tag).'" '.$selected.'>'.esc_attr($tag).'</option>';
	            }
	            echo '</select></td></tr>';
	            //  Last name
	            echo '<tr><th><label for="accf7_last_name">'.__("Last Name Field","wpop-accf").'</label></th>';
	            echo '<td><select name="accf7_fields[accf7_last_name]" id="accf7_last_name" class="widefat">';
	            echo '<option value="">'.__("Select field name for last name","wpop-accf").'</option>';
	            foreach ($tags as $key => $tag) {
	                $selected='';
	                if(isset($fields['accf7_last_name']) && $fields['accf7_last_name']==$tag)
	                    $selected='selected';

	                echo '<option value="'.esc_attr($tag).'" '.$selected.'>'.esc_attr($tag).'</option>';
	            }
	            echo '</select></td></tr>';
	            //  Phone
	            echo '<tr><th><label for="accf7_phone">'.__("Phone Number Field","wpop-accf").'</label></th>';
	            echo '<td><select name="accf7_fields[accf7_phone]" id="accf7_phone" class="widefat">';
	            echo '<option value="">'.__("Select field name for Phone","wpop-accf").'</option>';
	            foreach ($tags as $key => $tag) {
	                $selected='';
	                if(isset($fields['accf7_phone']) && $fields['accf7_phone']==$tag)
	                    $selected='selected';

	                echo '<option value="'.esc_attr($tag).'" '.$selected.'>'.esc_attr($tag).'</option>';
	            }
	            echo '</select></td></tr>';
	            //  organization
	            echo '<tr><th><label for="accf7_organization">'.__("Organization Field","wpop-accf").'</label></th>';
	            echo '<td><select name="accf7_fields[accf7_organization]" id="accf7_organization" class="widefat">';
	            echo '<option value="">'.__("Select field name for organization","wpop-accf").'</option>';
	            foreach ($tags as $key => $tag) {
	                $selected='';
	                if(isset($fields['accf7_organization']) && $fields['accf7_organization']==$tag)
	                    $selected='selected';

	                echo '<option value="'.esc_attr($tag).'" '.$selected.'>'.esc_attr($tag).'</option>';
	            }
	            echo '</select></td></tr>';
	            echo '</table>';
	           
	        }
	        else{
	            echo __('It seems your form does not contain tags, please add tags before!', 'wpop-accf');
	        }
	        echo '<hr>';
	        // Active Compaign starts
	        echo '<h1>'.__("Active Campaign","wpop-accf").'</h1>';
	        $ac=get_post_meta($post_id,'accf7_credentials',true);
	        echo '<p><label for="accf7_url">'.__("Active Campaign URL","wpop-accf").'</lable><input type="text" name="accf7_url" class="widefat" id="accf7_url" value="'.(isset($ac['url']) ?  esc_url($ac['url']) : '' ).'"></p>';
	        echo '<p><label for="accf7_api_key">'.__("Active Campaign API KEY","wpop-accf").'</lable><input type="text" name="accf7_api_key" class="widefat" id="accf7_api_key" value="'.(isset($ac['api_key']) ?  esc_attr($ac['api_key']) : '' ).'"></p>';
	        echo '<p><label for="accf7_list_id">'.__("Active Campaign Email List ID","wpop-accf").'</lable><input type="text" name="accf7_list_id" class="widefat" id="accf7_list_id" value="'.(isset($ac['list_id']) ?  esc_attr($ac['list_id']) : '' ).'"></p>';
	        
	        // Active Compaign ends
	        echo '<hr>';
	        // top div ends
	        echo '</div>';

		}
	}
	new ACCF7_Active_Campaign_Settings();
}