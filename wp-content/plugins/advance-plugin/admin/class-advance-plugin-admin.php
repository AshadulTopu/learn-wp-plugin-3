<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://ashadul-islam.com
 * @since      1.0.0
 *
 * @package    Advance_Plugin
 * @subpackage Advance_Plugin/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Advance_Plugin
 * @subpackage Advance_Plugin/admin
 * @author     Ashadul Islam <authoremail@gmail.com>
 */
class Advance_Plugin_Admin
{

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version)
	{

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Advance_Plugin_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Advance_Plugin_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/advance-plugin-admin.css', array(), $this->version, 'all');

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Advance_Plugin_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Advance_Plugin_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/advance-plugin-admin.js', array('jquery'), $this->version, false);

	}


	public function advance_plugin_admin_menu()
	{
		add_menu_page(
			'Book Management', // Page Title
			'Book Management', // Menu Title
			'manage_options', // Capability
			'book-management', // Menu Slug
			array($this, 'book_management'), // Callback Function
			'dashicons-admin-generic', // Icon URL
			6 // Position
		);

		add_submenu_page(
			'book-management', // Parent Slug
			'Dashboard', // Page Title
			'Dashboard', // Menu Title
			'manage_options', // Capability
			// 'book-management-dashboard', // Menu Slug
			'book-management',
			// array($this, 'book_management_dashboard') // Callback Function
			array($this, 'book_management'),
		);

		add_submenu_page(
			'book-management', // Parent Slug
			'Create Book', // Page Title
			'Create Book', // Menu Title
			'manage_options', // Capability
			'create-book', // Menu Slug
			array($this, 'create_book') // Callback Function
		);

		add_submenu_page(
			'book-management', // Parent Slug
			'Book List', // Page Title
			'Book List', // Menu Title
			'manage_options', // Capability
			'book-list', // Menu Slug
			array($this, 'book_list') // Callback Function
		);
	}

	public function book_management()
	{
		?>
		<div class="wrap">
			<h1>Book Management</h1>
			<p>Welcome to the admin page of the Book Management plugin!</p>
		</div>
		<?php
	}

	public function book_management_dashboard()
	{
		?>
		<div class="wrap">
			<h1>Book Management Dashboard</h1>
			<p>Welcome to the admin dashboard of the Book Management plugin!</p>
		</div>
		<?php
	}


	public function create_book()
	{
		?>
		<div class="wrap">
			<h1>Create Book</h1>
			<p>Welcome to the create book page of the Book Management plugin!</p>
		</div>
		<?php
	}

	public function book_list()
	{
		?>
		<div class="wrap">
			<h1>Book List</h1>
			<p>Welcome to the book list page of the Book Management plugin!</p>
		</div>
		<?php
	}

}
