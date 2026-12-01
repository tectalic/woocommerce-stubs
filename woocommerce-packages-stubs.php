<?php
/**
 * Generated stub declarations for WooCommerce.
 * @see https://woocommerce.com
 * @see https://github.com/tectalic/woocommerce-stubs
 */

namespace {
    /**
     * Class ActionScheduler_ActionClaim
     */
    class ActionScheduler_ActionClaim
    {
        /**
         * Claim ID.
         *
         * @var string
         */
        private $id = '';
        /**
         * Claimed action IDs.
         *
         * @var int[]
         */
        private $action_ids = array();
        /**
         * Construct.
         *
         * @param string $id Claim ID.
         * @param int[]  $action_ids Action IDs.
         */
        public function __construct($id, array $action_ids)
        {
        }
        /**
         * Get claim ID.
         */
        public function get_id()
        {
        }
        /**
         * Get IDs of claimed actions.
         */
        public function get_actions()
        {
        }
    }
    /**
     * Class ActionScheduler_ActionFactory
     */
    class ActionScheduler_ActionFactory
    {
        /**
         * Return stored actions for given params.
         *
         * @param string                        $status The action's status in the data store.
         * @param string                        $hook The hook to trigger when this action runs.
         * @param array                         $args Args to pass to callbacks when the hook is triggered.
         * @param ActionScheduler_Schedule|null $schedule The action's schedule.
         * @param string                        $group A group to put the action in.
         * phpcs:ignore Squiz.Commenting.FunctionComment.ExtraParamComment
         * @param int                           $priority The action priority.
         *
         * @return ActionScheduler_Action An instance of the stored action.
         */
        public function get_stored_action($status, $hook, array $args = array(), ?\ActionScheduler_Schedule $schedule = \null, $group = '')
        {
        }
        /**
         * Enqueue an action to run one time, as soon as possible (rather a specific scheduled time).
         *
         * This method creates a new action using the NullSchedule. In practice, this results in an action scheduled to
         * execute "now". Therefore, it will generally run as soon as possible but is not prioritized ahead of other actions
         * that are already past-due.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param string $group A group to put the action in.
         *
         * @return int The ID of the stored action.
         */
        public function async($hook, $args = array(), $group = '')
        {
        }
        /**
         * Same as async, but also supports $unique param.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param string $group A group to put the action in.
         * @param bool   $unique Whether to ensure the action is unique.
         *
         * @return int The ID of the stored action.
         */
        public function async_unique($hook, $args = array(), $group = '', $unique = \true)
        {
        }
        /**
         * Create single action.
         *
         * @param string $hook  The hook to trigger when this action runs.
         * @param array  $args  Args to pass when the hook is triggered.
         * @param int    $when  Unix timestamp when the action will run.
         * @param string $group A group to put the action in.
         *
         * @return int The ID of the stored action.
         */
        public function single($hook, $args = array(), $when = \null, $group = '')
        {
        }
        /**
         * Create single action only if there is no pending or running action with same name and params.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param int    $when Unix timestamp when the action will run.
         * @param string $group A group to put the action in.
         * @param bool   $unique Whether action scheduled should be unique.
         *
         * @return int The ID of the stored action.
         */
        public function single_unique($hook, $args = array(), $when = \null, $group = '', $unique = \true)
        {
        }
        /**
         * Create the first instance of an action recurring on a given interval.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param int    $first Unix timestamp for the first run.
         * @param int    $interval Seconds between runs.
         * @param string $group A group to put the action in.
         *
         * @return int The ID of the stored action.
         */
        public function recurring($hook, $args = array(), $first = \null, $interval = \null, $group = '')
        {
        }
        /**
         * Create the first instance of an action recurring on a given interval only if there is no pending or running action with same name and params.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param int    $first Unix timestamp for the first run.
         * @param int    $interval Seconds between runs.
         * @param string $group A group to put the action in.
         * @param bool   $unique Whether action scheduled should be unique.
         *
         * @return int The ID of the stored action.
         */
        public function recurring_unique($hook, $args = array(), $first = \null, $interval = \null, $group = '', $unique = \true)
        {
        }
        /**
         * Create the first instance of an action recurring on a Cron schedule.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param int    $base_timestamp The first instance of the action will be scheduled
         *        to run at a time calculated after this timestamp matching the cron
         *        expression. This can be used to delay the first instance of the action.
         * @param int    $schedule A cron definition string.
         * @param string $group A group to put the action in.
         *
         * @return int The ID of the stored action.
         */
        public function cron($hook, $args = array(), $base_timestamp = \null, $schedule = \null, $group = '')
        {
        }
        /**
         * Create the first instance of an action recurring on a Cron schedule only if there is no pending or running action with same name and params.
         *
         * @param string $hook The hook to trigger when this action runs.
         * @param array  $args Args to pass when the hook is triggered.
         * @param int    $base_timestamp The first instance of the action will be scheduled
         *        to run at a time calculated after this timestamp matching the cron
         *        expression. This can be used to delay the first instance of the action.
         * @param int    $schedule A cron definition string.
         * @param string $group A group to put the action in.
         * @param bool   $unique Whether action scheduled should be unique.
         *
         * @return int The ID of the stored action.
         **/
        public function cron_unique($hook, $args = array(), $base_timestamp = \null, $schedule = \null, $group = '', $unique = \true)
        {
        }
        /**
         * Create a successive instance of a recurring or cron action.
         *
         * Importantly, the action will be rescheduled to run based on the current date/time.
         * That means when the action is scheduled to run in the past, the next scheduled date
         * will be pushed forward. For example, if a recurring action set to run every hour
         * was scheduled to run 5 seconds ago, it will be next scheduled for 1 hour in the
         * future, which is 1 hour and 5 seconds from when it was last scheduled to run.
         *
         * Alternatively, if the action is scheduled to run in the future, and is run early,
         * likely via manual intervention, then its schedule will change based on the time now.
         * For example, if a recurring action set to run every day, and is run 12 hours early,
         * it will run again in 24 hours, not 36 hours.
         *
         * This slippage is less of an issue with Cron actions, as the specific run time can
         * be set for them to run, e.g. 1am each day. In those cases, and entire period would
         * need to be missed before there was any change is scheduled, e.g. in the case of an
         * action scheduled for 1am each day, the action would need to run an entire day late.
         *
         * @param ActionScheduler_Action $action The existing action.
         *
         * @return string The ID of the stored action
         * @throws InvalidArgumentException If $action is not a recurring action.
         */
        public function repeat($action)
        {
        }
        /**
         * Creates a scheduled action.
         *
         * This general purpose method can be used in place of specific methods such as async(),
         * async_unique(), single() or single_unique(), etc.
         *
         * @internal Not intended for public use, should not be overridden by subclasses.
         *
         * @param array $options {
         *     Describes the action we wish to schedule.
         *
         *     @type string     $type      Must be one of 'async', 'cron', 'recurring', or 'single'.
         *     @type string     $hook      The hook to be executed.
         *     @type array      $arguments Arguments to be passed to the callback.
         *     @type string     $group     The action group.
         *     @type bool       $unique    If the action should be unique.
         *     @type int        $when      Timestamp. Indicates when the action, or first instance of the action in the case
         *                                 of recurring or cron actions, becomes due.
         *     @type int|string $pattern   Recurrence pattern. This is either an interval in seconds for recurring actions
         *                                 or a cron expression for cron actions.
         *     @type int        $priority  Lower values means higher priority. Should be in the range 0-255.
         * }
         *
         * @return int The action ID. Zero if there was an error scheduling the action.
         */
        public function create(array $options = array())
        {
        }
        /**
         * Save action to database.
         *
         * @param ActionScheduler_Action $action Action object to save.
         *
         * @return int The ID of the stored action
         */
        protected function store(\ActionScheduler_Action $action)
        {
        }
        /**
         * Store action if it's unique.
         *
         * @param ActionScheduler_Action $action Action object to store.
         *
         * @return int ID of the created action. Will be 0 if action was not created.
         */
        protected function store_unique_action(\ActionScheduler_Action $action)
        {
        }
    }
    /**
     * Class ActionScheduler_AdminView_Deprecated
     *
     * Store deprecated public functions previously found in the ActionScheduler_AdminView class.
     * Keeps them out of the way of the main class.
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_AdminView_Deprecated
    {
        /**
         * Adjust parameters for custom post type.
         *
         * @param array $args Args.
         */
        public function action_scheduler_post_type_args($args)
        {
        }
        /**
         * Customise the post status related views displayed on the Scheduled Actions administration screen.
         *
         * @param array $views An associative array of views and view labels which can be used to filter the 'scheduled-action' posts displayed on the Scheduled Actions administration screen.
         * @return array $views An associative array of views and view labels which can be used to filter the 'scheduled-action' posts displayed on the Scheduled Actions administration screen.
         */
        public function list_table_views($views)
        {
        }
        /**
         * Do not include the "Edit" action for the Scheduled Actions administration screen.
         *
         * Hooked to the 'bulk_actions-edit-action-scheduler' filter.
         *
         * @param array $actions An associative array of actions which can be performed on the 'scheduled-action' post type.
         * @return array $actions An associative array of actions which can be performed on the 'scheduled-action' post type.
         */
        public function bulk_actions($actions)
        {
        }
        /**
         * Completely customer the columns displayed on the Scheduled Actions administration screen.
         *
         * Because we can't filter the content of the default title and date columns, we need to recreate our own
         * custom columns for displaying those post fields. For the column content, @see self::list_table_column_content().
         *
         * @param array $columns An associative array of columns that are use for the table on the Scheduled Actions administration screen.
         * @return array $columns An associative array of columns that are use for the table on the Scheduled Actions administration screen.
         */
        public function list_table_columns($columns)
        {
        }
        /**
         * Make our custom title & date columns use defaulting title & date sorting.
         *
         * @param array $columns An associative array of columns that can be used to sort the table on the Scheduled Actions administration screen.
         * @return array $columns An associative array of columns that can be used to sort the table on the Scheduled Actions administration screen.
         */
        public static function list_table_sortable_columns($columns)
        {
        }
        /**
         * Print the content for our custom columns.
         *
         * @param string $column_name The key for the column for which we should output our content.
         * @param int    $post_id The ID of the 'scheduled-action' post for which this row relates.
         */
        public static function list_table_column_content($column_name, $post_id)
        {
        }
        /**
         * Hide the inline "Edit" action for all 'scheduled-action' posts.
         *
         * Hooked to the 'post_row_actions' filter.
         *
         * @param array   $actions An associative array of actions which can be performed on the 'scheduled-action' post type.
         * @param WP_Post $post The 'scheduled-action' post object.
         * @return array $actions An associative array of actions which can be performed on the 'scheduled-action' post type.
         */
        public static function row_actions($actions, $post)
        {
        }
        /**
         * Run an action when triggered from the Action Scheduler administration screen.
         *
         * @codeCoverageIgnore
         */
        public static function maybe_execute_action()
        {
        }
        /**
         * Convert an interval of seconds into a two part human friendly string.
         *
         * The WordPress human_time_diff() function only calculates the time difference to one degree, meaning
         * even if an action is 1 day and 11 hours away, it will display "1 day". This function goes one step
         * further to display two degrees of accuracy.
         *
         * Based on Crontrol::interval() function by Edward Dale: https://wordpress.org/plugins/wp-crontrol/
         *
         * @return void
         */
        public static function admin_notices()
        {
        }
        /**
         * Filter search queries to allow searching by Claim ID (i.e. post_password).
         *
         * @param string   $orderby MySQL orderby string.
         * @param WP_Query $query Instance of a WP_Query object.
         * @return void
         */
        public function custom_orderby($orderby, $query)
        {
        }
        /**
         * Filter search queries to allow searching by Claim ID (i.e. post_password).
         *
         * @param string   $search MySQL search string.
         * @param WP_Query $query Instance of a WP_Query object.
         * @return void
         */
        public function search_post_password($search, $query)
        {
        }
        /**
         * Change messages when a scheduled action is updated.
         *
         * @param  array $messages Messages.
         * @return array
         */
        public function post_updated_messages($messages)
        {
        }
    }
    /**
     * Class ActionScheduler_AdminView
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_AdminView extends \ActionScheduler_AdminView_Deprecated
    {
        /**
         * Instance.
         *
         * @var null|self
         */
        private static $admin_view = \null;
        /**
         * Screen ID.
         *
         * @var string
         */
        private static $screen_id = 'tools_page_action-scheduler';
        /**
         * ActionScheduler_ListTable instance.
         *
         * @var ActionScheduler_ListTable
         */
        protected $list_table;
        /**
         * Get instance.
         *
         * @return ActionScheduler_AdminView
         * @codeCoverageIgnore
         */
        public static function instance()
        {
        }
        /**
         * Initialize.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Print system status report.
         */
        public function system_status_report()
        {
        }
        /**
         * Registers action-scheduler into WooCommerce > System status.
         *
         * @param array $tabs An associative array of tab key => label.
         * @return array $tabs An associative array of tab key => label, including Action Scheduler's tabs
         */
        public function register_system_status_tab(array $tabs)
        {
        }
        /**
         * Include Action Scheduler's administration under the Tools menu.
         *
         * A menu under the Tools menu is important for backward compatibility (as that's
         * where it started), and also provides more convenient access than the WooCommerce
         * System Status page, and for sites where WooCommerce isn't active.
         */
        public function register_menu()
        {
        }
        /**
         * Triggers processing of any pending actions.
         */
        public function process_admin_ui()
        {
        }
        /**
         * Initialize the list table early on WooCommerce's Scheduled Actions tab.
         */
        public function maybe_process_wc_admin_ui()
        {
        }
        /**
         * Renders the Admin UI
         */
        public function render_admin_ui()
        {
        }
        /**
         * Get the admin UI object and process any requested actions.
         *
         * @return ActionScheduler_ListTable
         */
        protected function get_list_table()
        {
        }
        /**
         * Action: admin_notices
         *
         * Maybe check past-due actions, and print notice.
         *
         * @uses $this->check_pastdue_actions()
         */
        public function maybe_check_pastdue_actions()
        {
        }
        /**
         * Check past-due actions, and print notice.
         */
        protected function check_pastdue_actions()
        {
        }
        /**
         * Provide more information about the screen and its data in the help tab.
         */
        public function add_help_tabs()
        {
        }
    }
    /**
     * Abstract WP_Async_Request class.
     *
     * @abstract
     */
    abstract class WP_Async_Request
    {
        /**
         * Prefix
         *
         * (default value: 'wp')
         *
         * @var string
         */
        protected $prefix = 'wp';
        /**
         * Action
         *
         * (default value: 'async_request')
         *
         * @var string
         */
        protected $action = 'async_request';
        /**
         * Identifier
         *
         * @var mixed
         */
        protected $identifier;
        /**
         * Data
         *
         * (default value: array())
         *
         * @var array
         */
        protected $data = array();
        /**
         * Initiate new async request
         */
        public function __construct()
        {
        }
        /**
         * Set data used during the request
         *
         * @param array $data Data.
         *
         * @return $this
         */
        public function data($data)
        {
        }
        /**
         * Dispatch the async request
         *
         * @return array|WP_Error
         */
        public function dispatch()
        {
        }
        /**
         * Get query args
         *
         * @return array
         */
        protected function get_query_args()
        {
        }
        /**
         * Get query URL
         *
         * @return string
         */
        protected function get_query_url()
        {
        }
        /**
         * Get post args
         *
         * @return array
         */
        protected function get_post_args()
        {
        }
        /**
         * Maybe handle
         *
         * Check for correct nonce and pass to handler.
         */
        public function maybe_handle()
        {
        }
        /**
         * Handle
         *
         * Override this method to perform any actions required
         * during the async request.
         */
        abstract protected function handle();
    }
    /**
     * ActionScheduler_AsyncRequest_QueueRunner class.
     */
    class ActionScheduler_AsyncRequest_QueueRunner extends \WP_Async_Request
    {
        /**
         * Data store for querying actions
         *
         * @var ActionScheduler_Store
         */
        protected $store;
        /**
         * Prefix for ajax hooks
         *
         * @var string
         */
        protected $prefix = 'as';
        /**
         * Action for ajax hooks
         *
         * @var string
         */
        protected $action = 'async_request_queue_runner';
        /**
         * Initiate new async request.
         *
         * @param ActionScheduler_Store $store Store object.
         */
        public function __construct(\ActionScheduler_Store $store)
        {
        }
        /**
         * Handle async requests
         *
         * Run a queue, and maybe dispatch another async request to run another queue
         * if there are still pending actions after completing a queue in this request.
         */
        protected function handle()
        {
        }
        /**
         * If the async request runner is needed and allowed to run, dispatch a request.
         */
        public function maybe_dispatch()
        {
        }
        /**
         * Only allow async requests when needed.
         *
         * Also allow 3rd party code to disable running actions via async requests.
         */
        protected function allow()
        {
        }
        /**
         * Chaining async requests can crash MySQL. A brief sleep call in PHP prevents that.
         */
        protected function get_sleep_seconds()
        {
        }
    }
    /**
     * Class ActionScheduler_Compatibility
     */
    class ActionScheduler_Compatibility
    {
        /**
         * Converts a shorthand byte value to an integer byte value.
         *
         * Wrapper for wp_convert_hr_to_bytes(), moved to load.php in WordPress 4.6 from media.php
         *
         * @link https://secure.php.net/manual/en/function.ini-get.php
         * @link https://secure.php.net/manual/en/faq.using.php#faq.using.shorthandbytes
         *
         * @param string $value A (PHP ini) byte value, either shorthand or ordinary.
         * @return int An integer byte value.
         */
        public static function convert_hr_to_bytes($value)
        {
        }
        /**
         * Attempts to raise the PHP memory limit for memory intensive processes.
         *
         * Only allows raising the existing limit and prevents lowering it.
         *
         * Wrapper for wp_raise_memory_limit(), added in WordPress v4.6.0
         *
         * @return bool|int|string The limit that was set or false on failure.
         */
        public static function raise_memory_limit()
        {
        }
        /**
         * Attempts to raise the PHP timeout for time intensive processes.
         *
         * Only allows raising the existing limit and prevents lowering it. Wrapper for wc_set_time_limit(), when available.
         *
         * @param int $limit The time limit in seconds.
         */
        public static function raise_time_limit($limit = 0)
        {
        }
    }
    /**
     * Class ActionScheduler_DataController
     *
     * The main plugin/initialization class for the data stores.
     *
     * Responsible for hooking everything up with WordPress.
     *
     * @package Action_Scheduler
     *
     * @since 3.0.0
     */
    class ActionScheduler_DataController
    {
        /** Action data store class name. */
        const DATASTORE_CLASS = 'ActionScheduler_DBStore';
        /** Logger data store class name. */
        const LOGGER_CLASS = 'ActionScheduler_DBLogger';
        /** Migration status option name. */
        const STATUS_FLAG = 'action_scheduler_migration_status';
        /** Migration status option value. */
        const STATUS_COMPLETE = 'complete';
        /** Migration minimum required PHP version. */
        const MIN_PHP_VERSION = '5.5';
        /**
         * Instance.
         *
         * @var ActionScheduler_DataController
         */
        private static $instance;
        /**
         * Sleep time in seconds.
         *
         * @var int
         */
        private static $sleep_time = 0;
        /**
         * Tick count required for freeing memory.
         *
         * @var int
         */
        private static $free_ticks = 50;
        /**
         * Get a flag indicating whether the migration environment dependencies are met.
         *
         * @return bool
         */
        public static function dependencies_met()
        {
        }
        /**
         * Get a flag indicating whether the migration is complete.
         *
         * @return bool Whether the flag has been set marking the migration as complete
         */
        public static function is_migration_complete()
        {
        }
        /**
         * Mark the migration as complete.
         */
        public static function mark_migration_complete()
        {
        }
        /**
         * Unmark migration when a plugin is de-activated. Will not work in case of silent activation, for example in an update.
         * We do this to mitigate the bug of lost actions which happens if there was an AS 2.x to AS 3.x migration in the past, but that plugin is now
         * deactivated and the site was running on AS 2.x again.
         */
        public static function mark_migration_incomplete()
        {
        }
        /**
         * Set the action store class name.
         *
         * @param string $class Classname of the store class.
         *
         * @return string
         */
        public static function set_store_class($class)
        {
        }
        /**
         * Set the action logger class name.
         *
         * @param string $class Classname of the logger class.
         *
         * @return string
         */
        public static function set_logger_class($class)
        {
        }
        /**
         * Set the sleep time in seconds.
         *
         * @param integer $sleep_time The number of seconds to pause before resuming operation.
         */
        public static function set_sleep_time($sleep_time)
        {
        }
        /**
         * Set the tick count required for freeing memory.
         *
         * @param integer $free_ticks The number of ticks to free memory on.
         */
        public static function set_free_ticks($free_ticks)
        {
        }
        /**
         * Free memory if conditions are met.
         *
         * @param int $ticks Current tick count.
         */
        public static function maybe_free_memory($ticks)
        {
        }
        /**
         * Reduce memory footprint by clearing the database query and object caches.
         */
        public static function free_memory()
        {
        }
        /**
         * Connect to table datastores if migration is complete.
         * Otherwise, proceed with the migration if the dependencies have been met.
         */
        public static function init()
        {
        }
        /**
         * Singleton factory.
         */
        public static function instance()
        {
        }
    }
    /**
     * ActionScheduler DateTime class.
     *
     * This is a custom extension to DateTime that
     */
    class ActionScheduler_DateTime extends \DateTime
    {
        /**
         * UTC offset.
         *
         * Only used when a timezone is not set. When a timezone string is
         * used, this will be set to 0.
         *
         * @var int
         */
        protected $utcOffset = 0;
        // phpcs:ignore WordPress.NamingConventions.ValidVariableName.PropertyNotSnakeCase
        /**
         * Get the unix timestamp of the current object.
         *
         * Missing in PHP 5.2 so just here so it can be supported consistently.
         *
         * @return int
         */
        #[\ReturnTypeWillChange]
        public function getTimestamp()
        {
        }
        /**
         * Set the UTC offset.
         *
         * This represents a fixed offset instead of a timezone setting.
         *
         * @param string|int $offset UTC offset value.
         */
        public function setUtcOffset($offset)
        {
        }
        /**
         * Returns the timezone offset.
         *
         * @return int
         * @link http://php.net/manual/en/datetime.getoffset.php
         */
        #[\ReturnTypeWillChange]
        public function getOffset()
        {
        }
        /**
         * Set the TimeZone associated with the DateTime
         *
         * @param DateTimeZone $timezone Timezone object.
         *
         * @return static
         * @link http://php.net/manual/en/datetime.settimezone.php
         */
        #[\ReturnTypeWillChange]
        public function setTimezone($timezone)
        {
        }
        /**
         * Get the timestamp with the WordPress timezone offset added or subtracted.
         *
         * @since  3.0.0
         * @return int
         */
        public function getOffsetTimestamp()
        {
        }
    }
    /**
     * ActionScheduler Exception Interface.
     *
     * Facilitates catching Exceptions unique to Action Scheduler.
     *
     * @package ActionScheduler
     * @since 2.1.0
     */
    interface ActionScheduler_Exception
    {
    }
    /**
     * Class ActionScheduler_FatalErrorMonitor
     */
    class ActionScheduler_FatalErrorMonitor
    {
        /**
         * ActionScheduler_ActionClaim instance.
         *
         * @var ActionScheduler_ActionClaim
         */
        private $claim = \null;
        /**
         * ActionScheduler_Store instance.
         *
         * @var ActionScheduler_Store
         */
        private $store = \null;
        /**
         * Current action's ID.
         *
         * @var int
         */
        private $action_id = 0;
        /**
         * Construct.
         *
         * @param ActionScheduler_Store $store Action store.
         */
        public function __construct(\ActionScheduler_Store $store)
        {
        }
        /**
         * Start monitoring.
         *
         * @param ActionScheduler_ActionClaim $claim Claimed actions.
         */
        public function attach(\ActionScheduler_ActionClaim $claim)
        {
        }
        /**
         * Stop monitoring.
         */
        public function detach()
        {
        }
        /**
         * Track specified action.
         *
         * @param int $action_id Action ID to track.
         */
        public function track_current_action($action_id)
        {
        }
        /**
         * Un-track action.
         */
        public function untrack_action()
        {
        }
        /**
         * Handle unexpected shutdown.
         */
        public function handle_unexpected_shutdown()
        {
        }
    }
    /**
     * InvalidAction Exception.
     *
     * Used for identifying actions that are invalid in some way.
     *
     * @package ActionScheduler
     */
    class ActionScheduler_InvalidActionException extends \InvalidArgumentException implements \ActionScheduler_Exception
    {
        /**
         * Create a new exception when the action's schedule cannot be fetched.
         *
         * @param string $action_id The action ID with bad args.
         * @param mixed  $schedule  Passed schedule.
         * @return static
         */
        public static function from_schedule($action_id, $schedule)
        {
        }
        /**
         * Create a new exception when the action's args cannot be decoded to an array.
         *
         * @param string $action_id The action ID with bad args.
         * @param mixed  $args      Passed arguments.
         * @return static
         */
        public static function from_decoding_args($action_id, $args = array())
        {
        }
    }
    /**
     * Action Scheduler Abstract List Table class
     *
     * This abstract class enhances WP_List_Table making it ready to use.
     *
     * By extending this class we can focus on describing how our table looks like,
     * which columns needs to be shown, filter, ordered by and more and forget about the details.
     *
     * This class supports:
     *  - Bulk actions
     *  - Search
     *  - Sortable columns
     *  - Automatic translations of the columns
     *
     * @codeCoverageIgnore
     * @since  2.0.0
     */
    abstract class ActionScheduler_Abstract_ListTable extends \WP_List_Table
    {
        /**
         * The table name
         *
         * @var string
         */
        protected $table_name;
        /**
         * Package name, used to get options from WP_List_Table::get_items_per_page.
         *
         * @var string
         */
        protected $package;
        /**
         * How many items do we render per page?
         *
         * @var int
         */
        protected $items_per_page = 10;
        /**
         * Enables search in this table listing. If this array
         * is empty it means the listing is not searchable.
         *
         * @var array
         */
        protected $search_by = array();
        /**
         * Columns to show in the table listing. It is a key => value pair. The
         * key must much the table column name and the value is the label, which is
         * automatically translated.
         *
         * @var array
         */
        protected $columns = array();
        /**
         * Defines the row-actions. It expects an array where the key
         * is the column name and the value is an array of actions.
         *
         * The array of actions are key => value, where key is the method name
         * (with the prefix row_action_<key>) and the value is the label
         * and title.
         *
         * @var array
         */
        protected $row_actions = array();
        /**
         * The Primary key of our table
         *
         * @var string
         */
        protected $ID = 'ID';
        /**
         * Enables sorting, it expects an array
         * of columns (the column names are the values)
         *
         * @var array
         */
        protected $sort_by = array();
        /**
         * The default sort order
         *
         * @var string
         */
        protected $filter_by = array();
        /**
         * The status name => count combinations for this table's items. Used to display status filters.
         *
         * @var array<string,int>
         */
        protected $status_counts = array();
        /**
         * Notices to display when loading the table. Array of arrays of form array( 'type' => {updated|error}, 'message' => 'This is the notice text display.' ).
         *
         * @var array
         */
        protected $admin_notices = array();
        /**
         * Localised string displayed in the <h1> element above the able.
         *
         * @var string
         */
        protected $table_header;
        /**
         * Enables bulk actions. It must be an array where the key is the action name
         * and the value is the label (which is translated automatically). It is important
         * to notice that it will check that the method exists (`bulk_$name`) and will throw
         * an exception if it does not exists.
         *
         * This class will automatically check if the current request has a bulk action, will do the
         * validations and afterwards will execute the bulk method, with two arguments. The first argument
         * is the array with primary keys, the second argument is a string with a list of the primary keys,
         * escaped and ready to use (with `IN`).
         *
         * @var array
         */
        protected $bulk_actions = array();
        /**
         * Makes translation easier, it basically just wraps
         * `_x` with some default (the package name).
         *
         * @param string $text The new text to translate.
         * @param string $context The context of the text.
         * @return string|void The translated text.
         *
         * @deprecated 3.0.0 Use `_x()` instead.
         */
        protected function translate($text, $context = '')
        {
        }
        /**
         * Reads `$this->bulk_actions` and returns an array that WP_List_Table understands. It
         * also validates that the bulk method handler exists. It throws an exception because
         * this is a library meant for developers and missing a bulk method is a development-time error.
         *
         * @return array
         *
         * @throws RuntimeException Throws RuntimeException when the bulk action does not have a callback method.
         */
        protected function get_bulk_actions()
        {
        }
        /**
         * Checks if the current request has a bulk action. If that is the case it will validate and will
         * execute the bulk method handler. Regardless if the action is valid or not it will redirect to
         * the previous page removing the current arguments that makes this request a bulk action.
         */
        protected function process_bulk_action()
        {
        }
        /**
         * Default code for deleting entries.
         * validated already by process_bulk_action()
         *
         * @param array  $ids ids of the items to delete.
         * @param string $ids_sql the sql for the ids.
         * @return void
         */
        protected function bulk_delete(array $ids, $ids_sql)
        {
        }
        /**
         * Prepares the _column_headers property which is used by WP_Table_List at rendering.
         * It merges the columns and the sortable columns.
         */
        protected function prepare_column_headers()
        {
        }
        /**
         * Reads $this->sort_by and returns the columns name in a format that WP_Table_List
         * expects
         */
        public function get_sortable_columns()
        {
        }
        /**
         * Returns the columns names for rendering. It adds a checkbox for selecting everything
         * as the first column
         */
        public function get_columns()
        {
        }
        /**
         * Get prepared LIMIT clause for items query
         *
         * @global wpdb $wpdb
         *
         * @return string Prepared LIMIT clause for items query.
         */
        protected function get_items_query_limit()
        {
        }
        /**
         * Returns the number of items to offset/skip for this current view.
         *
         * @return int
         */
        protected function get_items_offset()
        {
        }
        /**
         * Get prepared OFFSET clause for items query
         *
         * @global wpdb $wpdb
         *
         * @return string Prepared OFFSET clause for items query.
         */
        protected function get_items_query_offset()
        {
        }
        /**
         * Prepares the ORDER BY sql statement. It uses `$this->sort_by` to know which
         * columns are sortable. This requests validates the orderby $_GET parameter is a valid
         * column and sortable. It will also use order (ASC|DESC) using DESC by default.
         */
        protected function get_items_query_order()
        {
        }
        /**
         * Querystring arguments to persist between form submissions.
         *
         * @since 3.7.3
         *
         * @return string[]
         */
        protected function get_request_query_args_to_persist()
        {
        }
        /**
         * Return the sortable column specified for this request to order the results by, if any.
         *
         * @return string
         */
        protected function get_request_orderby()
        {
        }
        /**
         * Return the sortable column order specified for this request.
         *
         * @return string
         */
        protected function get_request_order()
        {
        }
        /**
         * Return the status filter for this request, if any.
         *
         * @return string
         */
        protected function get_request_status()
        {
        }
        /**
         * Return the search filter for this request, if any.
         *
         * @return string
         */
        protected function get_request_search_query()
        {
        }
        /**
         * Process and return the columns name. This is meant for using with SQL, this means it
         * always includes the primary key.
         *
         * @return array
         */
        protected function get_table_columns()
        {
        }
        /**
         * Check if the current request is doing a "full text" search. If that is the case
         * prepares the SQL to search texts using LIKE.
         *
         * If the current request does not have any search or if this list table does not support
         * that feature it will return an empty string.
         *
         * @return string
         */
        protected function get_items_query_search()
        {
        }
        /**
         * Prepares the SQL to filter rows by the options defined at `$this->filter_by`. Before trusting
         * any data sent by the user it validates that it is a valid option.
         */
        protected function get_items_query_filters()
        {
        }
        /**
         * Prepares the data to feed WP_Table_List.
         *
         * This has the core for selecting, sorting and filtering data. To keep the code simple
         * its logic is split among many methods (get_items_query_*).
         *
         * Beside populating the items this function will also count all the records that matches
         * the filtering criteria and will do fill the pagination variables.
         */
        public function prepare_items()
        {
        }
        /**
         * Display the table.
         *
         * @param string $which The name of the table.
         */
        public function extra_tablenav($which)
        {
        }
        /**
         * Set the data for displaying. It will attempt to unserialize (There is a chance that some columns
         * are serialized). This can be override in child classes for further data transformation.
         *
         * @param array $items Items array.
         */
        protected function set_items(array $items)
        {
        }
        /**
         * Renders the checkbox for each row, this is the first column and it is named ID regardless
         * of how the primary key is named (to keep the code simpler). The bulk actions will do the proper
         * name transformation though using `$this->ID`.
         *
         * @param array $row The row to render.
         */
        public function column_cb($row)
        {
        }
        /**
         * Renders the row-actions.
         *
         * This method renders the action menu, it reads the definition from the $row_actions property,
         * and it checks that the row action method exists before rendering it.
         *
         * @param array  $row Row to be rendered.
         * @param string $column_name Column name.
         * @return string
         */
        protected function maybe_render_actions($row, $column_name)
        {
        }
        /**
         * Process the bulk actions.
         *
         * @return void
         */
        protected function process_row_actions()
        {
        }
        /**
         * Default column formatting, it will escape everything for security.
         *
         * @param array  $item The item array.
         * @param string $column_name Column name to display.
         *
         * @return string
         */
        public function column_default($item, $column_name)
        {
        }
        /**
         * Display the table heading and search query, if any
         */
        protected function display_header()
        {
        }
        /**
         * Display the table heading and search query, if any
         */
        protected function display_admin_notices()
        {
        }
        /**
         * Prints the available statuses so the user can click to filter.
         */
        protected function display_filter_by_status()
        {
        }
        /**
         * Renders the table list, we override the original class to render the table inside a form
         * and to render any needed HTML (like the search box). By doing so the callee of a function can simple
         * forget about any extra HTML.
         */
        protected function display_table()
        {
        }
        /**
         * Process any pending actions.
         */
        public function process_actions()
        {
        }
        /**
         * Render the list table page, including header, notices, status filters and table.
         */
        public function display_page()
        {
        }
        /**
         * Get the text to display in the search box on the list table.
         */
        protected function get_search_box_placeholder()
        {
        }
        /**
         * Gets the screen per_page option name.
         *
         * @return string
         */
        protected function get_per_page_option_name()
        {
        }
    }
    /**
     * Implements the admin view of the actions.
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_ListTable extends \ActionScheduler_Abstract_ListTable
    {
        /**
         * The package name.
         *
         * @var string
         */
        protected $package = 'action-scheduler';
        /**
         * Columns to show (name => label).
         *
         * @var array
         */
        protected $columns = array();
        /**
         * Actions (name => label).
         *
         * @var array
         */
        protected $row_actions = array();
        /**
         * The active data stores
         *
         * @var ActionScheduler_Store
         */
        protected $store;
        /**
         * A logger to use for getting action logs to display
         *
         * @var ActionScheduler_Logger
         */
        protected $logger;
        /**
         * A ActionScheduler_QueueRunner runner instance (or child class)
         *
         * @var ActionScheduler_QueueRunner
         */
        protected $runner;
        /**
         * Bulk actions. The key of the array is the method name of the implementation.
         * Example: bulk_<key>(array $ids, string $sql_in).
         *
         * See the comments in the parent class for further details
         *
         * @var array
         */
        protected $bulk_actions = array();
        /**
         * Flag variable to render our notifications, if any, once.
         *
         * @var bool
         */
        protected static $did_notification = \false;
        /**
         * Statuses for which the Claim ID column is shown.
         *
         * @var string[]
         */
        private static $statuses_with_claim_id = array('in-progress', 'failed');
        /**
         * Array of seconds for common time periods, like week or month, alongside an internationalised string representation, i.e. "Day" or "Days"
         *
         * @var array
         */
        private static $time_periods;
        /**
         * Sets the current data store object into `store->action` and initialises the object.
         *
         * @param ActionScheduler_Store       $store Store object.
         * @param ActionScheduler_Logger      $logger Logger object.
         * @param ActionScheduler_QueueRunner $runner Runner object.
         */
        public function __construct(\ActionScheduler_Store $store, \ActionScheduler_Logger $logger, \ActionScheduler_QueueRunner $runner)
        {
        }
        /**
         * Handles setting the items_per_page option for this screen.
         *
         * @param mixed  $status Default false (to skip saving the current option).
         * @param string $option Screen option name.
         * @param int    $value  Screen option value.
         * @return int
         */
        public function set_items_per_page_option($status, $option, $value)
        {
        }
        /**
         * Convert an interval of seconds into a two part human friendly string.
         *
         * The WordPress human_time_diff() function only calculates the time difference to one degree, meaning
         * even if an action is 1 day and 11 hours away, it will display "1 day". This function goes one step
         * further to display two degrees of accuracy.
         *
         * Inspired by the Crontrol::interval() function by Edward Dale: https://wordpress.org/plugins/wp-crontrol/
         *
         * @param int $interval A interval in seconds.
         * @param int $periods_to_include Depth of time periods to include, e.g. for an interval of 70, and $periods_to_include of 2, both minutes and seconds would be included. With a value of 1, only minutes would be included.
         * @return string A human friendly string representation of the interval.
         */
        private static function human_interval($interval, $periods_to_include = 2)
        {
        }
        /**
         * Returns the recurrence of an action or 'Non-repeating'. The output is human readable.
         *
         * @param ActionScheduler_Action $action Action object.
         *
         * @return string
         */
        protected function get_recurrence($action)
        {
        }
        /**
         * Serializes the argument of an action to render it in a human friendly format.
         *
         * @param array $row The array representation of the current row of the table.
         *
         * @return string
         */
        public function column_args(array $row)
        {
        }
        /**
         * Prints the logs entries inline. We do so to avoid loading Javascript and other hacks to show it in a modal.
         *
         * @param array $row Action array.
         * @return string
         */
        public function column_log_entries(array $row)
        {
        }
        /**
         * Prints the logs entries inline. We do so to avoid loading Javascript and other hacks to show it in a modal.
         *
         * @param ActionScheduler_LogEntry $log_entry Log entry object.
         * @param DateTimezone             $timezone Timestamp.
         * @return string
         */
        protected function get_log_entry_html(\ActionScheduler_LogEntry $log_entry, \DateTimezone $timezone)
        {
        }
        /**
         * Render the hook name and action ID.
         *
         * @param array $row Action data.
         * @return string
         */
        public function column_hook($row)
        {
        }
        /**
         * Only display row actions for pending actions.
         *
         * @param array  $row         Row to render.
         * @param string $column_name Current row.
         *
         * @return string
         */
        protected function maybe_render_actions($row, $column_name)
        {
        }
        /**
         * Renders admin notifications
         *
         * Notifications:
         *  1. When the maximum number of tasks are being executed simultaneously.
         *  2. Notifications when a task is manually executed.
         *  3. Tables are missing.
         */
        public function display_admin_notices()
        {
        }
        /**
         * Prints the scheduled date in a human friendly format.
         *
         * @param array $row The array representation of the current row of the table.
         *
         * @return string
         */
        public function column_schedule($row)
        {
        }
        /**
         * Get the scheduled date in a human friendly format.
         *
         * @param ActionScheduler_Schedule $schedule Action's schedule.
         * @return string
         */
        protected function get_schedule_display_string(\ActionScheduler_Schedule $schedule)
        {
        }
        /**
         * Bulk delete.
         *
         * Deletes actions based on their ID. This is the handler for the bulk delete. It assumes the data
         * properly validated by the callee and it will delete the actions without any extra validation.
         *
         * @param int[]  $ids Action IDs.
         * @param string $ids_sql Inherited and unused.
         */
        protected function bulk_delete(array $ids, $ids_sql)
        {
        }
        /**
         * Implements the logic behind running an action. ActionScheduler_Abstract_ListTable validates the request and their
         * parameters are valid.
         *
         * @param int $action_id Action ID.
         */
        protected function row_action_cancel($action_id)
        {
        }
        /**
         * Implements the logic behind running an action. ActionScheduler_Abstract_ListTable validates the request and their
         * parameters are valid.
         *
         * @param int $action_id Action ID.
         */
        protected function row_action_run($action_id)
        {
        }
        /**
         * Force the data store schema updates.
         */
        protected function recreate_tables()
        {
        }
        /**
         * Implements the logic behind processing an action once an action link is clicked on the list table.
         *
         * @param int    $action_id Action ID.
         * @param string $row_action_type The type of action to perform on the action.
         */
        protected function process_row_action($action_id, $row_action_type)
        {
        }
        /**
         * {@inheritDoc}
         */
        public function prepare_items()
        {
        }
        /**
         * Get the text to display in the search box on the list table.
         */
        protected function get_search_box_button_text()
        {
        }
        /**
         * {@inheritDoc}
         */
        protected function get_per_page_option_name()
        {
        }
    }
    /**
     * Class ActionScheduler_LogEntry
     */
    class ActionScheduler_LogEntry
    {
        /**
         * Action's ID for log entry.
         *
         * @var int $action_id
         */
        protected $action_id = '';
        /**
         * Log entry's message.
         *
         * @var string $message
         */
        protected $message = '';
        /**
         * Log entry's date.
         *
         * @var Datetime $date
         */
        protected $date;
        /**
         * Constructor
         *
         * @param mixed    $action_id Action ID.
         * @param string   $message   Message.
         * @param Datetime $date      Datetime object with the time when this log entry was created. If this parameter is
         *                            not provided a new Datetime object (with current time) will be created.
         */
        public function __construct($action_id, $message, $date = \null)
        {
        }
        /**
         * Returns the date when this log entry was created
         *
         * @return Datetime
         */
        public function get_date()
        {
        }
        /**
         * Get action ID of log entry.
         */
        public function get_action_id()
        {
        }
        /**
         * Get log entry message.
         */
        public function get_message()
        {
        }
    }
    /**
     * Class ActionScheduler_NullLogEntry
     */
    class ActionScheduler_NullLogEntry extends \ActionScheduler_LogEntry
    {
        /**
         * Construct.
         *
         * @param string $action_id Action ID.
         * @param string $message   Log entry.
         */
        public function __construct($action_id = '', $message = '')
        {
        }
    }
    /**
     * Abstract class for setting a basic lock to throttle some action.
     *
     * Class ActionScheduler_Lock
     */
    abstract class ActionScheduler_Lock
    {
        /**
         * Instance.
         *
         * @var ActionScheduler_Lock
         */
        private static $locker = \null;
        /**
         * Duration of lock.
         *
         * @var int
         */
        protected static $lock_duration = \MINUTE_IN_SECONDS;
        /**
         * Check if a lock is set for a given lock type.
         *
         * @param string $lock_type A string to identify different lock types.
         * @return bool
         */
        public function is_locked($lock_type)
        {
        }
        /**
         * Set a lock.
         *
         * To prevent race conditions, implementations should avoid setting the lock if the lock is already held.
         *
         * @param string $lock_type A string to identify different lock types.
         * @return bool
         */
        abstract public function set($lock_type);
        /**
         * If a lock is set, return the timestamp it was set to expiry.
         *
         * @param string $lock_type A string to identify different lock types.
         * @return bool|int False if no lock is set, otherwise the timestamp for when the lock is set to expire.
         */
        abstract public function get_expiration($lock_type);
        /**
         * Get the amount of time to set for a given lock. 60 seconds by default.
         *
         * @param string $lock_type A string to identify different lock types.
         * @return int
         */
        protected function get_duration($lock_type)
        {
        }
        /**
         * Get instance.
         *
         * @return ActionScheduler_Lock
         */
        public static function instance()
        {
        }
    }
    /**
     * Provide a way to set simple transient locks to block behaviour
     * for up-to a given duration.
     *
     * Class ActionScheduler_OptionLock
     *
     * @since 3.0.0
     */
    class ActionScheduler_OptionLock extends \ActionScheduler_Lock
    {
        /**
         * Set a lock using options for a given amount of time (60 seconds by default).
         *
         * Using an autoloaded option avoids running database queries or other resource intensive tasks
         * on frequently triggered hooks, like 'init' or 'shutdown'.
         *
         * For example, ActionScheduler_QueueRunner->maybe_dispatch_async_request() uses a lock to avoid
         * calling ActionScheduler_QueueRunner->has_maximum_concurrent_batches() every time the 'shutdown',
         * hook is triggered, because that method calls ActionScheduler_QueueRunner->store->get_claim_count()
         * to find the current number of claims in the database.
         *
         * @param string $lock_type A string to identify different lock types.
         * @bool True if lock value has changed, false if not or if set failed.
         */
        public function set($lock_type)
        {
        }
        /**
         * If a lock is set, return the timestamp it was set to expiry.
         *
         * @param string $lock_type A string to identify different lock types.
         * @return bool|int False if no lock is set, otherwise the timestamp for when the lock is set to expire.
         */
        public function get_expiration($lock_type)
        {
        }
        /**
         * Given the lock string, derives the lock expiration timestamp (or false if it cannot be determined).
         *
         * @param string $lock_value String containing a timestamp, or pipe-separated combination of unique value and timestamp.
         *
         * @return false|int
         */
        private function get_expiration_from($lock_value)
        {
        }
        /**
         * Get the key to use for storing the lock in the transient
         *
         * @param string $lock_type A string to identify different lock types.
         * @return string
         */
        protected function get_key($lock_type)
        {
        }
        /**
         * Supplies the existing lock value, or null if not set.
         *
         * @param string $lock_type A string to identify different lock types.
         * @param int    $now       The timestamp to use.
         *
         * @return string|null
         */
        private function get_existing_lock($lock_type, int $now)
        {
        }
        /**
         * Supplies a lock value consisting of a unique value and the current timestamp, which are separated by a pipe
         * character.
         *
         * Example: (string) "649de012e6b262.09774912|1688068114"
         *
         * @param string $lock_type A string to identify different lock types.
         * @param int    $now       The timestamp to use.
         *
         * @return string
         */
        private function new_lock_value($lock_type, int $now): string
        {
        }
    }
    /**
     * Class ActionScheduler_QueueCleaner
     */
    class ActionScheduler_QueueCleaner
    {
        /**
         * The cleaner action hook is scheduled to run daily to initiate cleanup.
         *
         * @var string
         */
        private const RUN_SCHEDULED_CLEANER_HOOK = 'action_scheduler_run_actions_cleanup_hook';
        /**
         * Hook used to keep deleting old actions in batches, with at most one continuation pending at a time.
         *
         * @var string
         */
        private const CONTINUE_SCHEDULED_CLEANER_HOOK = 'action_scheduler_continue_actions_cleanup_hook';
        /**
         * The batch size.
         *
         * @var int
         */
        protected $batch_size;
        /**
         * ActionScheduler_Store instance.
         *
         * @var ActionScheduler_Store
         */
        private $store = \null;
        /**
         * 31 days in seconds.
         *
         * @var int
         */
        private $month_in_seconds = 2678400;
        /**
         * Default list of statuses purged by the cleaner process.
         *
         * @var string[]
         */
        private $default_statuses_to_purge = array(\ActionScheduler_Store::STATUS_COMPLETE, \ActionScheduler_Store::STATUS_CANCELED);
        /**
         * ActionScheduler_QueueCleaner constructor.
         *
         * @param ActionScheduler_Store|null $store      The store instance.
         * @param int                        $batch_size The batch size.
         */
        public function __construct(?\ActionScheduler_Store $store = \null, $batch_size = 20)
        {
        }
        /**
         * Registers action hooks to perform action deletions as a separate task.
         *
         * @since 4.0.0
         * @internal
         *
         * @return void
         */
        public function register_cleaner_hooks()
        {
        }
        /**
         * Register the recurring action deletion task.
         *
         * @since 4.0.0
         * @internal
         *
         * @return void
         */
        public function register_recurring_actions()
        {
        }
        /**
         * Performs action deletions by aggregating configurations and coordinating clean_actions as needed.
         *
         * @since 4.0.0 by default, failed actions are removed after three months.
         * @return array
         */
        public function delete_old_actions()
        {
        }
        /**
         * Delete selected actions based on status and date. The function's behavior depends on the context:
         * - For scheduled cleanup actions, the function operates within execution budget constraints optimized for high-traffic stores.
         * - Otherwise, it strictly follows the provided parameters without the scheduled cleanup optimizations.
         *
         * @param string[] $statuses_to_purge List of action statuses to purge. Defaults to canceled, complete.
         * @param DateTime $cutoff_date       Date limit for selecting actions. Defaults to 31 days ago.
         * @param int|null $batch_size        Maximum number of actions per status to delete. Defaults to 20.
         * @param string   $context           Calling process context. Defaults to `old`.
         *
         * @return array Actions deleted.
         */
        public function clean_actions(array $statuses_to_purge, \DateTime $cutoff_date, $batch_size = \null, $context = 'old')
        {
        }
        /**
         * Whether a continuation of the cleanup is already queued.
         *
         * @return bool
         */
        private function has_pending_continuation()
        {
        }
        /**
         * Delete actions.
         *
         * @param int[]  $actions_to_delete List of action IDs to delete.
         * @param int    $lifespan          Minimum scheduled age in seconds of the actions being deleted.
         * @param string $context           Context of the delete request.
         *
         * @return int[] Deleted action IDs.
         */
        private function delete_actions(array $actions_to_delete, $lifespan, $context = 'old')
        {
        }
        /**
         * Unclaim pending actions that have not been run within a given time limit.
         *
         * When called by ActionScheduler_Abstract_QueueRunner::run_cleanup(), the time limit passed
         * as a parameter is 10x the time limit used for queue processing.
         *
         * @param int $time_limit The number of seconds to allow a queue to run before unclaiming its pending actions. Default 300 (5 minutes).
         */
        public function reset_timeouts($time_limit = 300)
        {
        }
        /**
         * Mark actions that have been running for more than a given time limit as failed, based on
         * the assumption some uncatchable and unloggable fatal error occurred during processing.
         *
         * When called by ActionScheduler_Abstract_QueueRunner::run_cleanup(), the time limit passed
         * as a parameter is 10x the time limit used for queue processing.
         *
         * @param int $time_limit The number of seconds to allow an action to run before it is considered to have failed. Default 300 (5 minutes).
         */
        public function mark_failures($time_limit = 300)
        {
        }
        /**
         * Do all of the cleaning actions.
         *
         * @param int $time_limit The number of seconds to use as the timeout and failure period. Default 300 (5 minutes).
         */
        public function clean($time_limit = 300)
        {
        }
        /**
         * Get the batch size for cleaning the queue.
         *
         * @return int
         */
        protected function get_batch_size()
        {
        }
    }
    /**
     * Abstract class with common Queue Cleaner functionality.
     */
    abstract class ActionScheduler_Abstract_QueueRunner_Deprecated
    {
        /**
         * Get the maximum number of seconds a batch can run for.
         *
         * @deprecated 2.1.1
         * @return int The number of seconds.
         */
        protected function get_maximum_execution_time()
        {
        }
    }
    /**
     * Abstract class with common Queue Cleaner functionality.
     */
    abstract class ActionScheduler_Abstract_QueueRunner extends \ActionScheduler_Abstract_QueueRunner_Deprecated
    {
        /**
         * ActionScheduler_QueueCleaner instance.
         *
         * @var ActionScheduler_QueueCleaner
         */
        protected $cleaner;
        /**
         * ActionScheduler_FatalErrorMonitor instance.
         *
         * @var ActionScheduler_FatalErrorMonitor
         */
        protected $monitor;
        /**
         * ActionScheduler_Store instance.
         *
         * @var ActionScheduler_Store
         */
        protected $store;
        /**
         * The created time.
         *
         * Represents when the queue runner was constructed and used when calculating how long a PHP request has been running.
         * For this reason it should be as close as possible to the PHP request start time.
         *
         * @var int
         */
        private $created_time;
        /**
         * ActionScheduler_Abstract_QueueRunner constructor.
         *
         * @param ActionScheduler_Store|null             $store Store object.
         * @param ActionScheduler_FatalErrorMonitor|null $monitor Monitor object.
         * @param ActionScheduler_QueueCleaner|null      $cleaner Cleaner object.
         */
        public function __construct(?\ActionScheduler_Store $store = \null, ?\ActionScheduler_FatalErrorMonitor $monitor = \null, ?\ActionScheduler_QueueCleaner $cleaner = \null)
        {
        }
        /**
         * Process an individual action.
         *
         * @param int    $action_id The action ID to process.
         * @param string $context Optional identifier for the context in which this action is being processed, e.g. 'WP CLI' or 'WP Cron'
         *                        Generally, this should be capitalised and not localised as it's a proper noun.
         * @throws \Exception When error running action.
         */
        public function process_action($action_id, $context = '')
        {
        }
        /**
         * Fetches the action instance. On failure returns null instead of ActionScheduler_NullAction.
         *
         * @param int $action_id Action ID.
         * @return ActionScheduler_Action|null
         */
        private function fetch_complete_action(int $action_id)
        {
        }
        /**
         * Cancels the corrupted actions and performs the necessary cleanup to address identified side effects.
         *
         * @param int $action_id Action ID.
         * @return void
         */
        private function cancel_corrupted_action(int $action_id)
        {
        }
        /**
         * Marks actions as either having failed execution or failed validation, as appropriate.
         *
         * @param int       $action_id    Action ID.
         * @param Exception $e            Exception instance.
         * @param string    $context      Execution context.
         * @param bool      $valid_action If the action is valid.
         *
         * @return void
         */
        private function handle_action_error($action_id, $e, $context, $valid_action)
        {
        }
        /**
         * Schedule the next instance of the action if necessary.
         *
         * @param ActionScheduler_Action $action Action.
         * @param int                    $action_id Action ID.
         */
        protected function schedule_next_instance(\ActionScheduler_Action $action, $action_id)
        {
        }
        /**
         * Determine if the specified recurring action has been consistently failing.
         *
         * @param ActionScheduler_Action $action    The recurring action to be rescheduled.
         * @param int                    $action_id The ID of the recurring action.
         *
         * @return bool
         */
        private function recurring_action_is_consistently_failing(\ActionScheduler_Action $action, $action_id)
        {
        }
        /**
         * Run the queue cleaner.
         *
         * @deprecated since 4.0.0, action deletion is now handled automatically via a dedicated scheduled task.
         */
        protected function run_cleanup()
        {
        }
        /**
         * Get the number of concurrent batches a runner allows.
         *
         * @return int
         */
        public function get_allowed_concurrent_batches()
        {
        }
        /**
         * Check if the number of allowed concurrent batches is met or exceeded.
         *
         * @return bool
         */
        public function has_maximum_concurrent_batches()
        {
        }
        /**
         * Get the maximum number of seconds a batch can run for.
         *
         * @return int The number of seconds.
         */
        protected function get_time_limit()
        {
        }
        /**
         * Get the number of seconds the process has been running.
         *
         * @return int The number of seconds.
         */
        protected function get_execution_time()
        {
        }
        /**
         * Check if the host's max execution time is (likely) to be exceeded if processing more actions.
         *
         * @param int $processed_actions The number of actions processed so far - used to determine the likelihood of exceeding the time limit if processing another action.
         * @return bool
         */
        protected function time_likely_to_be_exceeded($processed_actions)
        {
        }
        /**
         * Get memory limit
         *
         * Based on WP_Background_Process::get_memory_limit()
         *
         * @return int
         */
        protected function get_memory_limit()
        {
        }
        /**
         * Memory exceeded
         *
         * Ensures the batch process never exceeds 90% of the maximum WordPress memory.
         *
         * Based on WP_Background_Process::memory_exceeded()
         *
         * @return bool
         */
        protected function memory_exceeded()
        {
        }
        /**
         * See if the batch limits have been exceeded, which is when memory usage is almost at
         * the maximum limit, or the time to process more actions will exceed the max time limit.
         *
         * Based on WC_Background_Process::batch_limits_exceeded()
         *
         * @param int $processed_actions The number of actions processed so far - used to determine the likelihood of exceeding the time limit if processing another action.
         * @return bool
         */
        protected function batch_limits_exceeded($processed_actions)
        {
        }
        /**
         * Process actions in the queue.
         *
         * @param string $context Optional identifier for the context in which this action is being processed, e.g. 'WP CLI' or 'WP Cron'
         *        Generally, this should be capitalised and not localised as it's a proper noun.
         * @return int The number of actions processed.
         */
        abstract public function run($context = '');
    }
    /**
     * Class ActionScheduler_QueueRunner
     */
    class ActionScheduler_QueueRunner extends \ActionScheduler_Abstract_QueueRunner
    {
        const WP_CRON_HOOK = 'action_scheduler_run_queue';
        const WP_CRON_SCHEDULE = 'every_minute';
        /**
         * ActionScheduler_AsyncRequest_QueueRunner instance.
         *
         * @var ActionScheduler_AsyncRequest_QueueRunner
         */
        protected $async_request;
        /**
         * ActionScheduler_QueueRunner instance.
         *
         * @var ActionScheduler_QueueRunner
         */
        private static $runner = \null;
        /**
         * Whether the cleaner instance is a non-default one.
         *
         * @var bool
         */
        private $is_custom_cleaner;
        /**
         * Number of processed actions.
         *
         * @var int
         */
        private $processed_actions_count = 0;
        /**
         * Get instance.
         *
         * @return ActionScheduler_QueueRunner
         * @codeCoverageIgnore
         */
        public static function instance()
        {
        }
        /**
         * ActionScheduler_QueueRunner constructor.
         *
         * @param ActionScheduler_Store|null                    $store Store object.
         * @param ActionScheduler_FatalErrorMonitor|null        $monitor Monitor object.
         * @param ActionScheduler_QueueCleaner|null             $cleaner Cleaner object.
         * @param ActionScheduler_AsyncRequest_QueueRunner|null $async_request Async request runner object.
         */
        public function __construct(?\ActionScheduler_Store $store = \null, ?\ActionScheduler_FatalErrorMonitor $monitor = \null, ?\ActionScheduler_QueueCleaner $cleaner = \null, ?\ActionScheduler_AsyncRequest_QueueRunner $async_request = \null)
        {
        }
        /**
         * Initialize.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Hook check for dispatching an async request.
         */
        public function hook_dispatch_async_request()
        {
        }
        /**
         * Unhook check for dispatching an async request.
         */
        public function unhook_dispatch_async_request()
        {
        }
        /**
         * Check if we should dispatch an async request to process actions.
         *
         * This method is attached to 'shutdown', so is called frequently. To avoid slowing down
         * the site, it mitigates the work performed in each request by:
         * 1. checking if it's in the admin context and then
         * 2. haven't run on the 'shutdown' hook within the lock time (60 seconds by default)
         * 3. haven't exceeded the number of allowed batches.
         *
         * The order of these checks is important, because they run from a check on a value:
         * 1. in memory - is_admin() maps to $GLOBALS or the WP_ADMIN constant
         * 2. in memory - transients use autoloaded options by default
         * 3. from a database query - has_maximum_concurrent_batches() run the query
         *    $this->store->get_claim_count() to find the current number of claims in the DB.
         *
         * If all of these conditions are met, then we request an async runner check whether it
         * should dispatch a request to process pending actions.
         */
        public function maybe_dispatch_async_request()
        {
        }
        /**
         * Process actions in the queue. Attached to self::WP_CRON_HOOK i.e. 'action_scheduler_run_queue'
         *
         * The $context param of this method defaults to 'WP Cron', because prior to Action Scheduler 3.0.0
         * that was the only context in which this method was run, and the self::WP_CRON_HOOK hook had no context
         * passed along with it. New code calling this method directly, or by triggering the self::WP_CRON_HOOK,
         * should set a context as the first parameter. For an example of this, refer to the code seen in
         *
         * @see ActionScheduler_AsyncRequest_QueueRunner::handle()
         *
         * @param string $context Optional identifier for the context in which this action is being processed, e.g. 'WP CLI' or 'WP Cron'
         *        Generally, this should be capitalised and not localised as it's a proper noun.
         * @return int The number of actions processed.
         */
        public function run($context = 'WP Cron')
        {
        }
        /**
         * Process a batch of actions pending in the queue.
         *
         * Actions are processed by claiming a set of pending actions then processing each one until either the batch
         * size is completed, or memory or time limits are reached, defined by @see $this->batch_limits_exceeded().
         *
         * @param int    $size The maximum number of actions to process in the batch.
         * @param string $context Optional identifier for the context in which this action is being processed, e.g. 'WP CLI' or 'WP Cron'
         *                        Generally, this should be capitalised and not localised as it's a proper noun.
         * @return int The number of actions processed.
         */
        protected function do_batch($size = 100, $context = '')
        {
        }
        /**
         * Flush the cache if possible (intended for use after a batch of actions has been processed).
         *
         * This is useful because running large batches can eat up memory and because invalid data can accrue in the
         * runtime cache, which may lead to unexpected results.
         */
        protected function clear_caches()
        {
        }
        /**
         * Add schedule to WP cron.
         *
         * @param array<string, array<string, int|string>> $schedules Schedules.
         * @return array<string, array<string, int|string>>
         */
        public function add_wp_cron_schedule($schedules)
        {
        }
    }
    /**
     * Class ActionScheduler_RecurringActionScheduler
     *
     * This class ensures that the `action_scheduler_ensure_recurring_actions` hook is triggered on a daily interval. This
     * simplifies the process for other plugins to register their recurring actions without requiring each plugin to query
     * or schedule actions independently on every request.
     */
    class ActionScheduler_RecurringActionScheduler
    {
        /**
         * @var string The hook of the scheduled recurring action that is run to trigger the
         *      `action_scheduler_ensure_recurring_actions` hook that plugins should use.  We can't directly have the
         *      scheduled action hook be the hook plugins should use because the actions will show as failed if no plugin
         *      was actively hooked into it.
         */
        private const RUN_SCHEDULED_RECURRING_ACTIONS_HOOK = 'action_scheduler_run_recurring_actions_schedule_hook';
        /**
         * Initialize the instance.  Should only be run on a single instance per request.
         *
         * @return void
         */
        public function init(): void
        {
        }
        /**
         * Schedule the recurring `action_scheduler_ensure_recurring_actions` action if not already scheduled.
         *
         * @return void
         */
        public function schedule_recurring_scheduler_hook(): void
        {
        }
        /**
         * Trigger the hook to allow other plugins to schedule their recurring actions.
         *
         * @return void
         */
        public function run_recurring_scheduler_hook(): void
        {
        }
    }
    /**
     * Used to safely deserialize schedule information when retrieving a stored scheduled action.
     *
     * This helps to guard against deserialization attacks, while maintaining backwards compatibility
     * with older versions of Action Scheduler.
     *
     * @internal This implementation is subject to change without notice or back-compat measures.
     * @see      https://github.com/woocommerce/action-scheduler/issues/1318
     * @since    4.1.0
     */
    class ActionScheduler_ScheduleDeserializer
    {
        /**
         * Maximum object-graph depth we will walk while vetting a blob.
         *
         * Real schedules nest only a handful of levels deep (a cron schedule's CronExpression graph is
         * the deepest at ~6). Anything beyond this bound is treated as untrustworthy rather than walked.
         *
         * @var int
         */
        private const MAX_GRAPH_DEPTH = 100;
        /**
         * Action Scheduler's own concrete schedule classes. Along with any class that implements
         * ActionScheduler_Schedule, these are always trusted.
         *
         * @var string[]
         */
        private const KNOWN_SCHEDULE_CLASSES = array(\ActionScheduler_SimpleSchedule::class, \ActionScheduler_IntervalSchedule::class, \ActionScheduler_CronSchedule::class, \ActionScheduler_CanceledSchedule::class, \ActionScheduler_NullSchedule::class);
        /**
         * The default supporting classes Action Scheduler is willing to instantiate when nested in a schedule.
         *
         * @var string[]
         */
        private const DEFAULT_NESTED_CLASSES = array(
            // The bundled CronExpression family, which ActionScheduler_CronSchedule nests.
            \CronExpression::class,
            \CronExpression_FieldFactory::class,
            \CronExpression_AbstractField::class,
            \CronExpression_MinutesField::class,
            \CronExpression_HoursField::class,
            \CronExpression_DayOfMonthField::class,
            \CronExpression_MonthField::class,
            \CronExpression_DayOfWeekField::class,
            \CronExpression_YearField::class,
            // Additional trusted classes, likely to be used in schedule representations.
            \ActionScheduler_DateTime::class,
            \DateTime::class,
            \DateTimeImmutable::class,
            \DateTimeZone::class,
            \DateInterval::class,
        );
        /**
         * The raw serialized schedule blob being deserialized.
         *
         * @var string
         */
        protected $source_data;
        /**
         * The class name of the outermost object in the blob.
         *
         * @var string
         */
        protected $outer_class;
        /**
         * List of classes that are known to be acceptable outer classes.
         *
         * @var string[]
         */
        private $allowed_scheduler_classes;
        /**
         * Any nested objects must be instances of one of these classes.
         *
         * @var string[]
         */
        private $allowed_nested_classes;
        /**
         * Object IDs already visited during the walk, keyed by spl_object_id, to short-circuit cycles
         * and shared references.
         *
         * @var array<int,bool>
         */
        private $seen = array();
        /**
         * Unexpected/disallowed class names discovered nested in the blob.
         *
         * @var string[]
         */
        private $potential_offenders;
        /**
         * Safely deserialize a stored schedule blob without instantiating unexpected classes.
         *
         * @param mixed $blob The raw serialized schedule blob as stored in the database.
         *
         * @return ActionScheduler_Schedule|false
         */
        public static function unserialize($blob)
        {
        }
        /**
         * Build our ActionScheduler_ScheduleDeserializer instance.
         *
         * @param array $allowed_scheduler_classes Scheduler classes we accept.
         * @param array $allowed_nested_classes    Nested classes we accept.
         */
        public function __construct(array $allowed_scheduler_classes, array $allowed_nested_classes)
        {
        }
        /**
         * Deserialize a blob of serialized data.
         *
         * @param mixed $serialized_blob Data to unserialize. Expected to be a string.
         *
         * @return ActionScheduler_Schedule|false
         */
        public function __invoke($serialized_blob)
        {
        }
        /**
         * Perform the two-pass deserialization for this instance's already-validated blob.
         *
         * @return ActionScheduler_Schedule|false
         */
        private function deserialize()
        {
        }
        /**
         * Walk the parsed graph once, recording unexpected (placeholder) classes and guarding traversal.
         *
         * Objects whose class was outside the safe set are __PHP_Incomplete_Class placeholders; their
         * original names are collected into $this->potential_offenders (the root is excluded — it is tracked
         * separately as $this->outer_class). Real objects are trusted and only recursed into so a placeholder
         * nested inside one is still found. A tampered blob can decode (via `r:`/`R:` references) into a
         * self-referential or extremely deep graph, so visited objects are tracked to short-circuit cycles
         * and shared references, and recursion depth is capped.
         *
         * @param mixed $value   The value to walk (object, array, or scalar).
         * @param bool  $is_root Whether $value is the outermost object (excluded from $this->potential_offenders).
         * @param int   $depth   Current recursion depth.
         *
         * @return bool True if the value was fully walked; false if it was too deep to vet safely.
         */
        private function scan_object_graph($value, bool $is_root, int $depth): bool
        {
        }
        /**
         * Handle a blob that references a class outside the vetted set.
         *
         * Always surfaces the event for observability. Under enforcement (the default) the blob is
         * rejected by returning false, which callers already handle like a corrupt schedule.
         *
         * Shadow mode ("report only") relaxes this, but only for a $shadow_eligible rejection — one where
         * the outermost object is a valid schedule and merely a *nested* class was unexpected. That is the
         * sole case where a mis-tuned allow-list could disrupt an otherwise-legitimate action, so it is the
         * only case shadow mode lets through. Structural rejections ($shadow_eligible false) — a top-level
         * non-schedule (the issue #1318 PoC) or an unwalkable object graph — have no legitimate form and are
         * always rejected, even in shadow mode, so report-only can never be downgraded into reviving the
         * vulnerability.
         *
         * @param string $offending_class The class that triggered the rejection.
         * @param bool   $shadow_eligible Whether shadow mode may let this particular rejection through.
         * @return ActionScheduler_Schedule|false False when rejected. A shadow-mode passthrough is only
         *                                        reached for a nested rejection, i.e. after the top-level
         *                                        schedule gate passed, so any object returned is a schedule.
         */
        protected function reject($offending_class, $shadow_eligible)
        {
        }
        /**
         * Decide whether the outermost class in a schedule blob may be instantiated.
         *
         * Allowed if the class is loaded and implements ActionScheduler_Schedule. A class that is not
         * loaded cannot be validated (and, prior to this change, already produced a broken action), so
         * rejecting it here does not regress any case that previously worked.
         *
         * @param string $class_name Class name discovered in the blob.
         * @return bool
         */
        private function is_schedule_implementation(string $class_name): bool
        {
        }
        /**
         * Decide whether a nested class (a property of the schedule) may be instantiated.
         *
         * The only classes Action Scheduler itself ever nests inside a schedule are the bundled
         * CronExpression family. Composite schedules that nest another schedule are also fine. The
         * default list is filterable so extenders can vet their own supporting classes.
         *
         * @param string   $class_name     Class name discovered nested in the blob.
         * @param string[] $allowed_nested The resolved nested allow-list to check against.
         *
         * @return bool
         */
        private function is_allowed_nested_class(string $class_name, array $allowed_nested): bool
        {
        }
        /**
         * Get the class name of an object parsed with a restricted allowed_classes set.
         *
         * Objects whose class was disallowed become __PHP_Incomplete_Class, which hides the original
         * name behind get_class(); it lives in the __PHP_Incomplete_Class_Name pseudo-property instead.
         * stdClass is never converted by PHP, so its real name is returned directly.
         *
         * @param object $maybe_incomplete Object parsed with a restricted allowed_classes set.
         * @return string The original class name, or '' if it cannot be determined.
         */
        private function class_name_of(object $maybe_incomplete): string
        {
        }
        /**
         * Whether an unexpected class causes the blob to be rejected (true) or merely reported while the
         * legacy, unrestricted deserialization proceeds (false, "shadow mode").
         *
         * Enforcement is on by default. Site owners can opt into shadow mode for a release to gather
         * data before enforcing, without changing any stored data.
         *
         * @return bool
         */
        public static function is_enforced(): bool
        {
        }
    }
    /**
     * Provides information about active and registered instances of Action Scheduler.
     */
    class ActionScheduler_SystemInformation
    {
        /**
         * Returns information about the plugin or theme which contains the current active version
         * of Action Scheduler.
         *
         * If this cannot be determined, or if Action Scheduler is being loaded via some other
         * method, then it will return an empty array. Otherwise, if populated, the array will
         * look like the following:
         *
         *     [
         *         'type' => 'plugin', # or 'theme'
         *         'name' => 'Name',
         *     ]
         *
         * @return array
         */
        public static function active_source(): array
        {
        }
        /**
         * Returns the directory path for the currently active installation of Action Scheduler.
         *
         * @return string
         */
        public static function active_source_path(): string
        {
        }
        /**
         * Get registered sources.
         *
         * It is not always possible to obtain this information. For instance, if earlier versions (<=3.9.0) of
         * Action Scheduler register themselves first, then the necessary data about registered sources will
         * not be available.
         *
         * @return array<string, string>
         */
        public static function get_sources()
        {
        }
    }
    /**
     * Class ActionScheduler_Versions
     */
    class ActionScheduler_Versions
    {
        /**
         * ActionScheduler_Versions instance.
         *
         * @var ActionScheduler_Versions
         */
        private static $instance = \null;
        /**
         * Versions.
         *
         * @var array<string, callable>
         */
        private $versions = array();
        /**
         * Registered sources.
         *
         * @var array<string, string>
         */
        private $sources = array();
        /**
         * Register version's callback.
         *
         * @param string   $version_string          Action Scheduler version.
         * @param callable $initialization_callback Callback to initialize the version.
         */
        public function register($version_string, $initialization_callback)
        {
        }
        /**
         * Get all versions.
         */
        public function get_versions()
        {
        }
        /**
         * Get registered sources.
         *
         * Use with caution: this method is only available as of Action Scheduler's 3.9.1
         * release and, owing to the way Action Scheduler is loaded, it's possible that the
         * class definition used at runtime will belong to an earlier version.
         *
         * @since 3.9.1
         *
         * @return array<string, string>
         */
        public function get_sources()
        {
        }
        /**
         * Get latest version registered.
         */
        public function latest_version()
        {
        }
        /**
         * Get callback for latest registered version.
         */
        public function latest_version_callback()
        {
        }
        /**
         * Get instance.
         *
         * @return ActionScheduler_Versions
         * @codeCoverageIgnore
         */
        public static function instance()
        {
        }
        /**
         * Initialize.
         *
         * @codeCoverageIgnore
         */
        public static function initialize_latest_version()
        {
        }
        /**
         * Returns information about the plugin or theme which contains the current active version
         * of Action Scheduler.
         *
         * If this cannot be determined, or if Action Scheduler is being loaded via some other
         * method, then it will return an empty array. Otherwise, if populated, the array will
         * look like the following:
         *
         *     [
         *         'type' => 'plugin', # or 'theme'
         *         'name' => 'Name',
         *     ]
         *
         * @deprecated 3.9.2 Use ActionScheduler_SystemInformation::active_source().
         *
         * @return array
         */
        public function active_source(): array
        {
        }
        /**
         * Returns the directory path for the currently active installation of Action Scheduler.
         *
         * @deprecated 3.9.2 Use ActionScheduler_SystemInformation::active_source_path().
         *
         * @return string
         */
        public function active_source_path(): string
        {
        }
    }
    /**
     * Class ActionScheduler_WPCommentCleaner
     *
     * @since 3.0.0
     */
    class ActionScheduler_WPCommentCleaner
    {
        /**
         * Post migration hook used to cleanup the WP comment table.
         *
         * @var string
         */
        protected static $cleanup_hook = 'action_scheduler/cleanup_wp_comment_logs';
        /**
         * An instance of the ActionScheduler_wpCommentLogger class to interact with the comments table.
         *
         * This instance should only be used as an interface. It should not be initialized.
         *
         * @var ActionScheduler_wpCommentLogger
         */
        protected static $wp_comment_logger = \null;
        /**
         * The key used to store the cached value of whether there are logs in the WP comment table.
         *
         * @var string
         */
        protected static $has_logs_option_key = 'as_has_wp_comment_logs';
        /**
         * Initialize the class and attach callbacks.
         */
        public static function init()
        {
        }
        /**
         * Determines if there are log entries in the wp comments table.
         *
         * Uses the flag set on migration completion set by @see self::maybe_schedule_cleanup().
         *
         * @return boolean Whether there are scheduled action comments in the comments table.
         */
        public static function has_logs()
        {
        }
        /**
         * Schedules the WP Post comment table cleanup to run in 6 months if it's not already scheduled.
         * Attached to the migration complete hook 'action_scheduler/migration_complete'.
         */
        public static function maybe_schedule_cleanup()
        {
        }
        /**
         * Delete all action comments from the WP Comments table.
         */
        public static function delete_all_action_comments()
        {
        }
        /**
         * Registers admin notices about the orphaned action logs.
         */
        public static function register_admin_notice()
        {
        }
        /**
         * Prints details about the orphaned action logs and includes information on where to learn more.
         */
        public static function print_admin_notice()
        {
        }
    }
    /**
     * Class ActionScheduler_wcSystemStatus
     */
    class ActionScheduler_wcSystemStatus
    {
        /**
         * The active data stores
         *
         * @var ActionScheduler_Store
         */
        protected $store;
        /**
         * Constructor method for ActionScheduler_wcSystemStatus.
         *
         * @param ActionScheduler_Store $store Active store object.
         *
         * @return void
         */
        public function __construct($store)
        {
        }
        /**
         * Display action data, including number of actions grouped by status and the oldest & newest action in each status.
         *
         * Helpful to identify issues, like a clogged queue.
         */
        public function render()
        {
        }
        /**
         * Get oldest and newest scheduled dates for a given set of statuses.
         *
         * @param array $status_keys Set of statuses to find oldest & newest action for.
         * @return array
         */
        protected function get_oldest_and_newest($status_keys)
        {
        }
        /**
         * Get oldest or newest scheduled date for a given status.
         *
         * @param string $status Action status label/name string.
         * @param string $date_type Oldest or Newest.
         * @return DateTime
         */
        protected function get_action_status_date($status, $date_type = 'oldest')
        {
        }
        /**
         * Get oldest or newest scheduled date for a given status.
         *
         * @param array $status_labels Set of statuses to find oldest & newest action for.
         * @param array $action_counts Number of actions grouped by status.
         * @param array $oldest_and_newest Date of the oldest and newest action with each status.
         */
        protected function get_template($status_labels, $action_counts, $oldest_and_newest)
        {
        }
        /**
         * Is triggered when invoking inaccessible methods in an object context.
         *
         * @param string $name Name of method called.
         * @param array  $arguments Parameters to invoke the method with.
         *
         * @return mixed
         * @link https://php.net/manual/en/language.oop5.overloading.php#language.oop5.overloading.methods
         */
        public function __call($name, $arguments)
        {
        }
    }
    /**
     * Abstract for WP-CLI commands.
     */
    abstract class ActionScheduler_WPCLI_Command extends \WP_CLI_Command
    {
        const DATE_FORMAT = 'Y-m-d H:i:s O';
        /**
         * Keyed arguments.
         *
         * @var string[]
         */
        protected $args;
        /**
         * Positional arguments.
         *
         * @var array<string, string>
         */
        protected $assoc_args;
        /**
         * Construct.
         *
         * @param string[]              $args       Positional arguments.
         * @param array<string, string> $assoc_args Keyed arguments.
         * @throws \Exception When loading a CLI command file outside of WP CLI context.
         */
        public function __construct(array $args, array $assoc_args)
        {
        }
        /**
         * Execute command.
         */
        abstract public function execute();
        /**
         * Get the scheduled date in a human friendly format.
         *
         * @see ActionScheduler_ListTable::get_schedule_display_string()
         * @param ActionScheduler_Schedule $schedule Schedule.
         * @return string
         */
        protected function get_schedule_display_string(\ActionScheduler_Schedule $schedule)
        {
        }
        /**
         * Transforms arguments with '__' from CSV into expected arrays.
         *
         * @see \WP_CLI\CommandWithDBObject::process_csv_arguments_to_arrays()
         * @link https://github.com/wp-cli/entity-command/blob/c270cc9a2367cb8f5845f26a6b5e203397c91392/src/WP_CLI/CommandWithDBObject.php#L99
         * @return void
         */
        protected function process_csv_arguments_to_arrays()
        {
        }
    }
}
namespace Action_Scheduler\WP_CLI\Action {
    /**
     * WP-CLI command: action-scheduler action cancel
     */
    class Cancel_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
        /**
         * Cancel single action.
         *
         * @param string $hook The hook that the job will trigger.
         * @param array  $callback_args Args that would have been passed to the job.
         * @param string $group The group the job is assigned to.
         * @return void
         */
        protected function cancel_single($hook, $callback_args, $group)
        {
        }
        /**
         * Cancel all actions.
         *
         * @param string $hook The hook that the job will trigger.
         * @param array  $callback_args Args that would have been passed to the job.
         * @param string $group The group the job is assigned to.
         * @return void
         */
        protected function cancel_all($hook, $callback_args, $group)
        {
        }
        /**
         * Print a success message.
         *
         * @return void
         */
        protected function print_success()
        {
        }
        /**
         * Convert an exception into a WP CLI error.
         *
         * @param \Exception $e The error object.
         * @param bool       $multiple Boolean if multiple actions.
         * @throws \WP_CLI\ExitException When an error occurs.
         * @return void
         */
        protected function print_error(\Exception $e, $multiple)
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action create
     */
    class Create_Command extends \ActionScheduler_WPCLI_Command
    {
        const ASYNC_OPTS = array('async', 0);
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
        /**
         * Print a success message with the action ID.
         *
         * @param int    $action_id   Created action ID.
         * @param string $action_type Type of action.
         *
         * @return void
         */
        protected function print_success($action_id, $action_type)
        {
        }
        /**
         * Convert an exception into a WP CLI error.
         *
         * @param \Exception $e The error object.
         * @throws \WP_CLI\ExitException When an error occurs.
         * @return void
         */
        protected function print_error(\Exception $e)
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action delete
     */
    class Delete_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Array of action IDs to delete.
         *
         * @var int[]
         */
        protected $action_ids = array();
        /**
         * Number of deleted, failed, and total actions deleted.
         *
         * @var array<string, int>
         */
        protected $action_counts = array('deleted' => 0, 'failed' => 0, 'total' => 0);
        /**
         * Construct.
         *
         * @param string[]              $args       Positional arguments.
         * @param array<string, string> $assoc_args Keyed arguments.
         */
        public function __construct(array $args, array $assoc_args)
        {
        }
        /**
         * Execute.
         *
         * @return void
         */
        public function execute()
        {
        }
        /**
         * Action: action_scheduler_deleted_action
         *
         * @param int $action_id Action ID.
         * @return void
         */
        public function on_action_deleted($action_id)
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action generate
     */
    class Generate_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
        /**
         * Schedule multiple single actions.
         *
         * @param int    $schedule_start Starting timestamp of first action.
         * @param int    $interval How long to wait between runs.
         * @param int    $count Limit number of actions to schedule.
         * @param string $hook The hook to trigger.
         * @param array  $args Arguments to pass when the hook triggers.
         * @param string $group The group to assign this job to.
         * @return int[] IDs of actions added.
         */
        protected function generate($schedule_start, $interval, $count, $hook, array $args = array(), $group = '')
        {
        }
        /**
         * Print a success message with the action ID.
         *
         * @param int    $actions_added Number of actions generated.
         * @param string $action_type   Type of actions scheduled.
         * @return void
         */
        protected function print_success($actions_added, $action_type)
        {
        }
        /**
         * Convert an exception into a WP CLI error.
         *
         * @param \Exception $e The error object.
         * @throws \WP_CLI\ExitException When an error occurs.
         * @return void
         */
        protected function print_error(\Exception $e)
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action get
     */
    class Get_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
    }
    // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaping output is not necessary in WP CLI.
    /**
     * WP-CLI command: action-scheduler action list
     */
    class List_Command extends \ActionScheduler_WPCLI_Command
    {
        const PARAMETERS = array('hook', 'args', 'date', 'date_compare', 'modified', 'modified_compare', 'group', 'status', 'claimed', 'per_page', 'offset', 'orderby', 'order');
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action next
     */
    class Next_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Execute command.
         *
         * @return void
         */
        public function execute()
        {
        }
    }
    /**
     * WP-CLI command: action-scheduler action run
     */
    class Run_Command extends \ActionScheduler_WPCLI_Command
    {
        /**
         * Array of action IDs to execute.
         *
         * @var int[]
         */
        protected $action_ids = array();
        /**
         * Number of executed, failed, ignored, invalid, and total actions.
         *
         * @var array<string, int>
         */
        protected $action_counts = array('executed' => 0, 'failed' => 0, 'ignored' => 0, 'invalid' => 0, 'total' => 0);
        /**
         * Construct.
         *
         * @param string[]              $args       Positional arguments.
         * @param array<string, string> $assoc_args Keyed arguments.
         */
        public function __construct(array $args, array $assoc_args)
        {
        }
        /**
         * Execute.
         *
         * @return void
         */
        public function execute()
        {
        }
        /**
         * Action: action_scheduler_execution_ignored
         *
         * @param int $action_id Action ID.
         * @return void
         */
        public function on_action_ignored($action_id)
        {
        }
        /**
         * Action: action_scheduler_after_execute
         *
         * @param int $action_id Action ID.
         * @return void
         */
        public function on_action_executed($action_id)
        {
        }
        /**
         * Action: action_scheduler_failed_execution
         *
         * @param int        $action_id Action ID.
         * @param \Exception $e         Exception.
         * @return void
         */
        public function on_action_failed($action_id, \Exception $e)
        {
        }
        /**
         * Action: action_scheduler_failed_validation
         *
         * @param int        $action_id Action ID.
         * @param \Exception $e         Exception.
         * @return void
         */
        public function on_action_invalid($action_id, \Exception $e)
        {
        }
    }
}
namespace {
    /**
     * Commands for Action Scheduler.
     */
    class ActionScheduler_WPCLI_Clean_Command extends \WP_CLI_Command
    {
        /**
         * Run the Action Scheduler Queue Cleaner
         *
         * ## OPTIONS
         *
         * [--batch-size=<size>]
         * : The maximum number of actions to delete per batch. Defaults to 20.
         *
         * [--batches=<size>]
         * : Limit execution to a number of batches. Defaults to 0, meaning batches will continue all eligible actions are deleted.
         *
         * [--status=<status>]
         * : Only clean actions with the specified status. Defaults to Canceled, Completed. Define multiple statuses as a comma separated string (without spaces), e.g. `--status=complete,failed,canceled`
         *
         * [--before=<datestring>]
         * : Only delete actions with scheduled date older than this. Defaults to 31 days. e.g `--before='7 days ago'`, `--before='02-Feb-2020 20:20:20'`
         *
         * [--pause=<seconds>]
         * : The number of seconds to pause between batches. Default no pause.
         *
         * @param array $args Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @throws \WP_CLI\ExitException When an error occurs.
         *
         * @subcommand clean
         */
        public function clean($args, $assoc_args)
        {
        }
        /**
         * Print WP CLI message about how many batches of actions were processed.
         *
         * @param int $batches_processed Number of batches processed.
         */
        protected function print_total_batches(int $batches_processed)
        {
        }
        /**
         * Convert an exception into a WP CLI error.
         *
         * @param Exception $e The error object.
         */
        protected function print_error(\Exception $e)
        {
        }
        /**
         * Print a success message with the number of completed actions.
         *
         * @param int $actions_deleted Number of deleted actions.
         */
        protected function print_success(int $actions_deleted)
        {
        }
    }
    /**
     * WP CLI Queue runner.
     *
     * This class can only be called from within a WP CLI instance.
     */
    class ActionScheduler_WPCLI_QueueRunner extends \ActionScheduler_Abstract_QueueRunner
    {
        /**
         * Whether the cleaner instance is a non-default one.
         *
         * @var bool
         */
        private $is_custom_cleaner;
        /**
         * Claimed actions.
         *
         * @var array
         */
        protected $actions;
        /**
         * ActionScheduler_ActionClaim instance.
         *
         * @var ActionScheduler_ActionClaim
         */
        protected $claim;
        /**
         * Progress bar instance.
         *
         * @var \cli\progress\Bar
         */
        protected $progress_bar;
        /**
         * ActionScheduler_WPCLI_QueueRunner constructor.
         *
         * @param ActionScheduler_Store|null             $store Store object.
         * @param ActionScheduler_FatalErrorMonitor|null $monitor Monitor object.
         * @param ActionScheduler_QueueCleaner|null      $cleaner Cleaner object.
         *
         * @throws Exception When this is not run within WP CLI.
         */
        public function __construct(?\ActionScheduler_Store $store = \null, ?\ActionScheduler_FatalErrorMonitor $monitor = \null, ?\ActionScheduler_QueueCleaner $cleaner = \null)
        {
        }
        /**
         * Set up the Queue before processing.
         *
         * @param int    $batch_size The batch size to process.
         * @param array  $hooks      The hooks being used to filter the actions claimed in this batch.
         * @param string $group      The group of actions to claim with this batch.
         * @param bool   $force      Whether to force running even with too many concurrent processes.
         *
         * @return int The number of actions that will be run.
         * @throws \WP_CLI\ExitException When there are too many concurrent batches.
         */
        public function setup($batch_size, $hooks = array(), $group = '', $force = \false)
        {
        }
        /**
         * Add our hooks to the appropriate actions.
         */
        protected function add_hooks()
        {
        }
        /**
         * Set up the WP CLI progress bar.
         */
        protected function setup_progress_bar()
        {
        }
        /**
         * Process actions in the queue.
         *
         * @param string $context Optional runner context. Default 'WP CLI'.
         *
         * @return int The number of actions processed.
         */
        public function run($context = 'WP CLI')
        {
        }
        /**
         * Handle WP CLI message when the action is starting.
         *
         * @param int $action_id Action ID.
         */
        public function before_execute($action_id)
        {
        }
        /**
         * Handle WP CLI message when the action has completed.
         *
         * @param int                         $action_id ActionID.
         * @param null|ActionScheduler_Action $action The instance of the action. Default to null for backward compatibility.
         */
        public function after_execute($action_id, $action = \null)
        {
        }
        /**
         * Handle WP CLI message when the action has failed.
         *
         * @param int       $action_id Action ID.
         * @param Exception $exception Exception.
         * @throws \WP_CLI\ExitException With failure message.
         */
        public function action_failed($action_id, $exception)
        {
        }
        /**
         * Sleep and help avoid hitting memory limit
         *
         * @param int $sleep_time Amount of seconds to sleep.
         * @deprecated 3.0.0
         */
        protected function stop_the_insanity($sleep_time = 0)
        {
        }
        /**
         * Maybe trigger the stop_the_insanity() method to free up memory.
         */
        protected function maybe_stop_the_insanity()
        {
        }
    }
    /**
     * Commands for Action Scheduler.
     */
    class ActionScheduler_WPCLI_Scheduler_command extends \WP_CLI_Command
    {
        /**
         * Force tables schema creation for Action Scheduler
         *
         * ## OPTIONS
         *
         * @param array $args Positional arguments.
         * @param array $assoc_args Keyed arguments.
         *
         * @subcommand fix-schema
         */
        public function fix_schema($args, $assoc_args)
        {
        }
        /**
         * Run the Action Scheduler
         *
         * ## OPTIONS
         *
         * [--batch-size=<size>]
         * : The maximum number of actions to run. Defaults to 100.
         *
         * [--batches=<size>]
         * : Limit execution to a number of batches. Defaults to 0, meaning batches will continue being executed until all actions are complete.
         *
         * [--cleanup-batch-size=<size>]
         * : The maximum number of actions to clean up. Defaults to the value of --batch-size.
         *
         * [--hooks=<hooks>]
         * : Only run actions with the specified hook. Omitting this option runs actions with any hook. Define multiple hooks as a comma separated string (without spaces), e.g. `--hooks=hook_one,hook_two,hook_three`
         *
         * [--group=<group>]
         * : Only run actions from the specified group. Omitting this option runs actions from all groups.
         *
         * [--exclude-groups=<groups>]
         * : Run actions from all groups except the specified group(s). Define multiple groups as a comma separated string (without spaces), e.g. '--group_a,group_b'. This option is ignored when `--group` is used.
         *
         * [--free-memory-on=<count>]
         * : The number of actions to process between freeing memory. 0 disables freeing memory. Default 50.
         *
         * [--pause=<seconds>]
         * : The number of seconds to pause when freeing memory. Default no pause.
         *
         * [--force]
         * : Whether to force execution despite the maximum number of concurrent processes being exceeded.
         *
         * @param array $args Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @throws \WP_CLI\ExitException When an error occurs.
         *
         * @subcommand run
         */
        public function run($args, $assoc_args)
        {
        }
        /**
         * Converts a string of comma-separated values into an array of those same values.
         *
         * @param string $string The string of one or more comma separated values.
         *
         * @return array
         */
        private function parse_comma_separated_string($string): array
        {
        }
        /**
         * Print WP CLI message about how many actions are about to be processed.
         *
         * @param int $total Number of actions found.
         */
        protected function print_total_actions($total)
        {
        }
        /**
         * Print WP CLI message about how many batches of actions were processed.
         *
         * @param int $batches_completed Number of completed batches.
         */
        protected function print_total_batches($batches_completed)
        {
        }
        /**
         * Convert an exception into a WP CLI error.
         *
         * @param Exception $e The error object.
         *
         * @throws \WP_CLI\ExitException Under some conditions WP CLI may throw an exception.
         */
        protected function print_error(\Exception $e)
        {
        }
        /**
         * Print a success message with the number of completed actions.
         *
         * @param int $actions_completed Number of completed actions.
         */
        protected function print_success($actions_completed)
        {
        }
    }
}
namespace Action_Scheduler\WP_CLI {
    /**
     * Action command for Action Scheduler.
     */
    class Action_Command extends \WP_CLI_Command
    {
        /**
         * Cancel the next occurrence or all occurrences of a scheduled action.
         *
         * ## OPTIONS
         *
         * [<hook>]
         * : Name of the action hook.
         *
         * [--group=<group>]
         * : The group the job is assigned to.
         *
         * [--args=<args>]
         * : JSON object of arguments assigned to the job.
         * ---
         * default: []
         * ---
         *
         * [--all]
         * : Cancel all occurrences of a scheduled action.
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function cancel(array $args, array $assoc_args)
        {
        }
        /**
         * Creates a new scheduled action.
         *
         * ## OPTIONS
         *
         * <hook>
         * : Name of the action hook.
         *
         * <start>
         * : A unix timestamp representing the date you want the action to start. Also 'async' or 'now' to enqueue an async action.
         *
         * [--args=<args>]
         * : JSON object of arguments to pass to callbacks when the hook triggers.
         * ---
         * default: []
         * ---
         *
         * [--cron=<cron>]
         * : A cron-like schedule string (https://crontab.guru/).
         * ---
         * default: ''
         * ---
         *
         * [--group=<group>]
         * : The group to assign this job to.
         * ---
         * default: ''
         * ---
         *
         * [--interval=<interval>]
         * : Number of seconds to wait between runs.
         * ---
         * default: 0
         * ---
         *
         * ## EXAMPLES
         *
         *     wp action-scheduler action create hook_async async
         *     wp action-scheduler action create hook_single 1627147598
         *     wp action-scheduler action create hook_recurring 1627148188 --interval=5
         *     wp action-scheduler action create hook_cron 1627147655 --cron='5 4 * * *'
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function create(array $args, array $assoc_args)
        {
        }
        /**
         * Delete existing scheduled action(s).
         *
         * ## OPTIONS
         *
         * <id>...
         * : One or more IDs of actions to delete.
         * ---
         * default: 0
         * ---
         *
         * ## EXAMPLES
         *
         *     # Delete the action with id 100
         *     $ wp action-scheduler action delete 100
         *
         *     # Delete the actions with ids 100 and 200
         *     $ wp action-scheduler action delete 100 200
         *
         *     # Delete the first five pending actions in 'action-scheduler' group
         *     $ wp action-scheduler action delete $( wp action-scheduler action list --status=pending --group=action-scheduler --format=ids )
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function delete(array $args, array $assoc_args)
        {
        }
        /**
         * Generates some scheduled actions.
         *
         * ## OPTIONS
         *
         * <hook>
         * : Name of the action hook.
         *
         * <start>
         * : The Unix timestamp representing the date you want the action to start.
         *
         * [--count=<count>]
         * : Number of actions to create.
         * ---
         * default: 1
         * ---
         *
         * [--interval=<interval>]
         * : Number of seconds to wait between runs.
         * ---
         * default: 0
         * ---
         *
         * [--args=<args>]
         * : JSON object of arguments to pass to callbacks when the hook triggers.
         * ---
         * default: []
         * ---
         *
         * [--group=<group>]
         * : The group to assign this job to.
         * ---
         * default: ''
         * ---
         *
         * ## EXAMPLES
         *
         *     wp action-scheduler action generate test_multiple 1627147598 --count=5 --interval=5
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function generate(array $args, array $assoc_args)
        {
        }
        /**
         * Get details about a scheduled action.
         *
         * ## OPTIONS
         *
         * <id>
         * : The ID of the action to get.
         * ---
         * default: 0
         * ---
         *
         * [--field=<field>]
         * : Instead of returning the whole action, returns the value of a single field.
         *
         * [--fields=<fields>]
         * : Limit the output to specific fields (comma-separated). Defaults to all fields.
         *
         * [--format=<format>]
         * : Render output in a particular format.
         * ---
         * default: table
         * options:
         *   - table
         *   - csv
         *   - json
         *   - yaml
         * ---
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function get(array $args, array $assoc_args)
        {
        }
        /**
         * Get a list of scheduled actions.
         *
         * Display actions based on all arguments supported by
         * [as_get_scheduled_actions()](https://actionscheduler.org/api/#function-reference--as_get_scheduled_actions).
         *
         * ## OPTIONS
         *
         * [--<field>=<value>]
         * : One or more arguments to pass to as_get_scheduled_actions().
         *
         * [--field=<field>]
         * : Prints the value of a single property for each action.
         *
         * [--fields=<fields>]
         * : Limit the output to specific object properties.
         *
         * [--format=<format>]
         * : Render output in a particular format.
         * ---
         * default: table
         * options:
         *   - table
         *   - csv
         *   - ids
         *   - json
         *   - count
         *   - yaml
         * ---
         *
         * ## AVAILABLE FIELDS
         *
         * These fields will be displayed by default for each action:
         *
         * * id
         * * hook
         * * status
         * * group
         * * recurring
         * * scheduled_date
         *
         * These fields are optionally available:
         *
         * * args
         * * log_entries
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         *
         * @subcommand list
         */
        public function subcommand_list(array $args, array $assoc_args)
        {
        }
        /**
         * Get logs for a scheduled action.
         *
         * ## OPTIONS
         *
         * <id>
         * : The ID of the action to get.
         * ---
         * default: 0
         * ---
         *
         * @param array $args Positional arguments.
         * @return void
         */
        public function logs(array $args)
        {
        }
        /**
         * Get the ID or timestamp of the next scheduled action.
         *
         * ## OPTIONS
         *
         * <hook>
         * : The hook of the next scheduled action.
         *
         * [--args=<args>]
         * : JSON object of arguments to search for next scheduled action.
         * ---
         * default: []
         * ---
         *
         * [--group=<group>]
         * : The group to which the next scheduled action is assigned.
         * ---
         * default: ''
         * ---
         *
         * [--raw]
         * : Display the raw output of as_next_scheduled_action() (timestamp or boolean).
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function next(array $args, array $assoc_args)
        {
        }
        /**
         * Run existing scheduled action(s).
         *
         * ## OPTIONS
         *
         * <id>...
         * : One or more IDs of actions to run.
         * ---
         * default: 0
         * ---
         *
         * ## EXAMPLES
         *
         *     # Run the action with id 100
         *     $ wp action-scheduler action run 100
         *
         *     # Run the actions with ids 100 and 200
         *     $ wp action-scheduler action run 100 200
         *
         *     # Run the first five pending actions in 'action-scheduler' group
         *     $ wp action-scheduler action run $( wp action-scheduler action list --status=pending --group=action-scheduler --format=ids )
         *
         * @param array $args       Positional arguments.
         * @param array $assoc_args Keyed arguments.
         * @return void
         */
        public function run(array $args, array $assoc_args)
        {
        }
    }
    /**
     * Class Migration_Command
     *
     * @package Action_Scheduler\WP_CLI
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class Migration_Command extends \WP_CLI_Command
    {
        /**
         * Number of actions migrated.
         *
         * @var int
         */
        private $total_processed = 0;
        /**
         * Register the command with WP-CLI
         */
        public function register()
        {
        }
        /**
         * Process the data migration.
         *
         * @param array $positional_args Required for WP CLI. Not used in migration.
         * @param array $assoc_args Optional arguments.
         *
         * @return void
         */
        public function migrate($positional_args, $assoc_args)
        {
        }
        /**
         * Build the config object used to create the Runner
         *
         * @param array $args Optional arguments.
         *
         * @return ActionScheduler\Migration\Config
         */
        private function get_migration_config($args)
        {
        }
        /**
         * Hook command line logging into migration actions.
         */
        private function init_logging()
        {
        }
    }
    /**
     * WP_CLI progress bar for Action Scheduler.
     */
    /**
     * Class ProgressBar
     *
     * @package Action_Scheduler\WP_CLI
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class ProgressBar
    {
        /**
         * Current number of ticks.
         *
         * @var integer
         */
        protected $total_ticks;
        /**
         * Total number of ticks.
         *
         * @var integer
         */
        protected $count;
        /**
         * Progress bar update interval.
         *
         * @var integer
         */
        protected $interval;
        /**
         * Progress bar message.
         *
         * @var string
         */
        protected $message;
        /**
         * Instance.
         *
         * @var \cli\progress\Bar
         */
        protected $progress_bar;
        /**
         * ProgressBar constructor.
         *
         * @param string  $message    Text to display before the progress bar.
         * @param integer $count      Total number of ticks to be performed.
         * @param integer $interval   Optional. The interval in milliseconds between updates. Default 100.
         *
         * @throws \Exception When this is not run within WP CLI.
         */
        public function __construct($message, $count, $interval = 100)
        {
        }
        /**
         * Increment the progress bar ticks.
         */
        public function tick()
        {
        }
        /**
         * Get the progress bar tick count.
         *
         * @return int
         */
        public function current()
        {
        }
        /**
         * Finish the current progress bar.
         */
        public function finish()
        {
        }
        /**
         * Set the message used when creating the progress bar.
         *
         * @param string $message The message to be used when the next progress bar is created.
         */
        public function set_message($message)
        {
        }
        /**
         * Set the count for a new progress bar.
         *
         * @param integer $count The total number of ticks expected to complete.
         */
        public function set_count($count)
        {
        }
        /**
         * Set up the progress bar.
         */
        protected function setup_progress_bar()
        {
        }
    }
    /**
     * System info WP-CLI commands for Action Scheduler.
     */
    class System_Command
    {
        /**
         * Data store for querying actions
         *
         * @var ActionScheduler_Store
         */
        protected $store;
        /**
         * Construct.
         */
        public function __construct()
        {
        }
        /**
         * Print in-use data store class.
         *
         * @param array $args       Positional args.
         * @param array $assoc_args Keyed args.
         * @return void
         *
         * @subcommand data-store
         */
        public function datastore(array $args, array $assoc_args)
        {
        }
        /**
         * Print in-use runner class.
         *
         * @param array $args       Positional args.
         * @param array $assoc_args Keyed args.
         * @return void
         */
        public function runner(array $args, array $assoc_args)
        {
        }
        /**
         * Get system status.
         *
         * @param array $args       Positional args.
         * @param array $assoc_args Keyed args.
         * @return void
         */
        public function status(array $args, array $assoc_args)
        {
        }
        /**
         * Display the active version, or all registered versions.
         *
         * ## OPTIONS
         *
         * [--all]
         * : List all registered versions.
         *
         * @param array $args       Positional args.
         * @param array $assoc_args Keyed args.
         * @return void
         */
        public function version(array $args, array $assoc_args)
        {
        }
        /**
         * Display the current source, or all registered sources.
         *
         * ## OPTIONS
         *
         * [--all]
         * : List all registered sources.
         *
         * [--fullpath]
         * : List full path of source(s).
         *
         * @param array $args       Positional args.
         * @param array $assoc_args Keyed args.
         * @uses ActionScheduler_SystemInformation::active_source_path()
         * @uses \WP_CLI\Formatter::display_items()
         * @uses $this->get_latest_version()
         * @return void
         */
        public function source(array $args, array $assoc_args)
        {
        }
        /**
         * Get current data store.
         *
         * @return string
         */
        protected function get_current_datastore()
        {
        }
        /**
         * Get latest version.
         *
         * @param null|\ActionScheduler_Versions $instance Versions.
         * @return string
         */
        protected function get_latest_version($instance = null)
        {
        }
        /**
         * Get current runner.
         *
         * @return string
         */
        protected function get_current_runner()
        {
        }
        /**
         * Get oldest and newest scheduled dates for a given set of statuses.
         *
         * @param array $status_keys Set of statuses to find oldest & newest action for.
         * @return array
         */
        protected function get_oldest_and_newest($status_keys)
        {
        }
        /**
         * Get oldest or newest scheduled date for a given status.
         *
         * @param string $status Action status label/name string.
         * @param string $date_type Oldest or Newest.
         * @return string
         */
        protected function get_action_status_date($status, $date_type = 'oldest')
        {
        }
    }
}
namespace {
    /**
     * Class ActionScheduler
     *
     * @codeCoverageIgnore
     */
    abstract class ActionScheduler
    {
        /**
         * Plugin file path.
         *
         * @var string
         */
        private static $plugin_file = '';
        /**
         * ActionScheduler_ActionFactory instance.
         *
         * @var ActionScheduler_ActionFactory
         */
        private static $factory = \null;
        /**
         * Data store is initialized.
         *
         * @var bool
         */
        private static $data_store_initialized = \false;
        /**
         * Initialized from a plugin's uninstall routine.
         *
         * @var bool
         */
        private static $is_uninstalling = \false;
        /**
         * Factory.
         */
        public static function factory()
        {
        }
        /**
         * Get Store instance.
         */
        public static function store()
        {
        }
        /**
         * Get Lock instance.
         */
        public static function lock()
        {
        }
        /**
         * Get Logger instance.
         */
        public static function logger()
        {
        }
        /**
         * Get QueueRunner instance.
         */
        public static function runner()
        {
        }
        /**
         * Get AdminView instance.
         */
        public static function admin_view()
        {
        }
        /**
         * Whether this copy of Action Scheduler was initialized from a plugin's uninstall routine.
         *
         * WordPress deactivates a plugin before including its uninstall.php, so a plugin that bundles
         * Action Scheduler has to load and initialize it there in order to clean up its own actions. Such
         * a request must not set up the runtime: WordPress deletes the host plugin's files later in the
         * same request, so anything left hooked or newly scheduled outlives the code that would serve it.
         *
         * @since 4.2.0
         *
         * @return bool
         */
        public static function is_uninstalling()
        {
        }
        /**
         * Get the absolute system path to the plugin directory, or a file therein
         *
         * @static
         * @param string $path Path relative to plugin directory.
         * @return string
         */
        public static function plugin_path($path)
        {
        }
        /**
         * Get the absolute URL to the plugin directory, or a file therein
         *
         * @static
         * @param string $path Path relative to plugin directory.
         * @return string
         */
        public static function plugin_url($path)
        {
        }
        /**
         * Autoload.
         *
         * @param string $class Class name.
         */
        public static function autoload($class)
        {
        }
        /**
         * Initialize the plugin
         *
         * @static
         * @param string $plugin_file Plugin file path.
         */
        public static function init($plugin_file)
        {
        }
        /**
         * Check whether the AS data store has been initialized.
         *
         * @param string $function_name The name of the function being called. Optional. Default `null`.
         * @return bool
         */
        public static function is_initialized($function_name = \null)
        {
        }
        /**
         * Determine if the class is one of our abstract classes.
         *
         * @since 3.0.0
         *
         * @param string $class The class name.
         *
         * @return bool
         */
        protected static function is_class_abstract($class)
        {
        }
        /**
         * Determine if the class is one of our migration classes.
         *
         * @since 3.0.0
         *
         * @param string $class The class name.
         *
         * @return bool
         */
        protected static function is_class_migration($class)
        {
        }
        /**
         * Determine if the class is one of our WP CLI classes.
         *
         * @since 3.0.0
         *
         * @param string $class The class name.
         *
         * @return bool
         */
        protected static function is_class_cli($class)
        {
        }
        /**
         * Clone.
         */
        final public function __clone()
        {
        }
        /**
         * Wakeup.
         */
        final public function __wakeup()
        {
        }
        /**
         * Construct.
         */
        final private function __construct()
        {
        }
        /** Deprecated **/
        /**
         * Get DateTime object.
         *
         * @param null|string $when     Date/time string.
         * @param string      $timezone Timezone string.
         */
        public static function get_datetime_object($when = \null, $timezone = 'UTC')
        {
        }
        /**
         * Issue deprecated warning if an Action Scheduler function is called in the shutdown hook.
         *
         * @param string $function_name The name of the function being called.
         * @deprecated 3.1.6.
         */
        public static function check_shutdown_hook($function_name)
        {
        }
    }
    /**
     * Class ActionScheduler_Schedule
     */
    interface ActionScheduler_Schedule
    {
        /**
         * Get the date & time this schedule was created to run, or calculate when it should be run
         * after a given date & time.
         *
         * @param null|DateTime $after Timestamp.
         * @return DateTime|null
         */
        public function next(?\DateTime $after = \null);
        /**
         * Identify the schedule as (not) recurring.
         *
         * @return bool
         */
        public function is_recurring();
    }
    /**
     * Class ActionScheduler_Abstract_Schedule
     */
    abstract class ActionScheduler_Schedule_Deprecated implements \ActionScheduler_Schedule
    {
        /**
         * Get the date & time this schedule was created to run, or calculate when it should be run
         * after a given date & time.
         *
         * @param DateTime $after DateTime to calculate against.
         *
         * @return DateTime|null
         */
        public function next(?\DateTime $after = \null)
        {
        }
    }
    /**
     * Class ActionScheduler_Abstract_Schedule
     */
    abstract class ActionScheduler_Abstract_Schedule extends \ActionScheduler_Schedule_Deprecated
    {
        /**
         * The date & time the schedule is set to run.
         *
         * @var DateTime
         */
        private $scheduled_date = \null;
        /**
         * Timestamp equivalent of @see $this->scheduled_date
         *
         * @var int
         */
        protected $scheduled_timestamp = \null;
        /**
         * Construct.
         *
         * @param DateTime $date The date & time to run the action.
         */
        public function __construct(\DateTime $date)
        {
        }
        /**
         * Check if a schedule should recur.
         *
         * @return bool
         */
        abstract public function is_recurring();
        /**
         * Calculate when the next instance of this schedule would run based on a given date & time.
         *
         * @param DateTime $after Start timestamp.
         * @return DateTime
         */
        abstract protected function calculate_next(\DateTime $after);
        /**
         * Get the next date & time when this schedule should run after a given date & time.
         *
         * @param DateTime $after Start timestamp.
         * @return DateTime|null
         */
        public function get_next(\DateTime $after)
        {
        }
        /**
         * Get the date & time the schedule is set to run.
         *
         * @return DateTime|null
         */
        public function get_date()
        {
        }
        /**
         * For PHP 5.2 compat, because DateTime objects can't be serialized
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Wakeup.
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_Abstract_RecurringSchedule
     */
    abstract class ActionScheduler_Abstract_RecurringSchedule extends \ActionScheduler_Abstract_Schedule
    {
        /**
         * The date & time the first instance of this schedule was setup to run (which may not be this instance).
         *
         * Schedule objects are attached to an action object. Each schedule stores the run date for that
         * object as the start date - @see $this->start - and logic to calculate the next run date after
         * that - @see $this->calculate_next(). The $first_date property also keeps a record of when the very
         * first instance of this chain of schedules ran.
         *
         * @var DateTime
         */
        private $first_date = \null;
        /**
         * Timestamp equivalent of @see $this->first_date
         *
         * @var int
         */
        protected $first_timestamp = \null;
        /**
         * The recurrence between each time an action is run using this schedule.
         * Used to calculate the start date & time. Can be a number of seconds, in the
         * case of ActionScheduler_IntervalSchedule, or a cron expression, as in the
         * case of ActionScheduler_CronSchedule. Or something else.
         *
         * @var mixed
         */
        protected $recurrence;
        /**
         * Construct.
         *
         * @param DateTime      $date The date & time to run the action.
         * @param mixed         $recurrence The data used to determine the schedule's recurrence.
         * @param DateTime|null $first (Optional) The date & time the first instance of this interval schedule ran. Default null, meaning this is the first instance.
         */
        public function __construct(\DateTime $date, $recurrence, ?\DateTime $first = \null)
        {
        }
        /**
         * Schedule is recurring.
         *
         * @return bool
         */
        public function is_recurring()
        {
        }
        /**
         * Get the date & time of the first schedule in this recurring series.
         *
         * @return DateTime|null
         */
        public function get_first_date()
        {
        }
        /**
         * Get the schedule's recurrence.
         *
         * @return string
         */
        public function get_recurrence()
        {
        }
        /**
         * For PHP 5.2 compat, since DateTime objects can't be serialized
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Unserialize recurring schedules serialized/stored prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, schedules used different property names to refer
         * to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. This was addressed in
         * Action Scheduler 3.0.0, where properties and property names were aligned for better
         * inheritance. To maintain backward compatibility with scheduled serialized and stored
         * prior to 3.0, we need to correctly map the old property names.
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_Abstract_Schema
     *
     * @package Action_Scheduler
     *
     * @codeCoverageIgnore
     *
     * Utility class for creating/updating custom tables
     */
    abstract class ActionScheduler_Abstract_Schema
    {
        /**
         * Increment this value in derived class to trigger a schema update.
         *
         * @var int
         */
        protected $schema_version = 1;
        /**
         * Schema version stored in database.
         *
         * @var string
         */
        protected $db_version;
        /**
         * Names of tables that will be registered by this class.
         *
         * @var array
         */
        protected $tables = array();
        /**
         * Can optionally be used by concrete classes to carry out additional initialization work
         * as needed.
         */
        public function init()
        {
        }
        /**
         * Register tables with WordPress, and create them if needed.
         *
         * @param bool $force_update Optional. Default false. Use true to always run the schema update.
         *
         * @return void
         */
        public function register_tables($force_update = \false)
        {
        }
        /**
         * Get table definition.
         *
         * @param string $table The name of the table.
         *
         * @return string The CREATE TABLE statement, suitable for passing to dbDelta
         */
        abstract protected function get_table_definition($table);
        /**
         * Determine if the database schema is out of date
         * by comparing the integer found in $this->schema_version
         * with the option set in the WordPress options table
         *
         * @return bool
         */
        private function schema_update_required()
        {
        }
        /**
         * Update the option in WordPress to indicate that
         * our schema is now up to date
         *
         * @return void
         */
        private function mark_schema_update_complete()
        {
        }
        /**
         * Update the schema for the given table
         *
         * @param string $table The name of the table to update.
         *
         * @return void
         */
        private function update_table($table)
        {
        }
        /**
         * Get full table name.
         *
         * @param string $table Table name.
         *
         * @return string The full name of the table, including the
         *                table prefix for the current blog
         */
        protected function get_full_table_name($table)
        {
        }
        /**
         * Confirms that all of the tables registered by this schema class have been created.
         *
         * @return bool
         */
        public function tables_exist()
        {
        }
    }
    /**
     * Class ActionScheduler_Logger
     *
     * @codeCoverageIgnore
     */
    abstract class ActionScheduler_Logger
    {
        /**
         * Instance.
         *
         * @var null|self
         */
        private static $logger = \null;
        /**
         * Get instance.
         *
         * @return ActionScheduler_Logger
         */
        public static function instance()
        {
        }
        /**
         * Create log entry.
         *
         * @param string        $action_id Action ID.
         * @param string        $message   Log message.
         * @param DateTime|null $date      Log date.
         *
         * @return string The log entry ID
         */
        abstract public function log($action_id, $message, ?\DateTime $date = \null);
        /**
         * Get action's log entry.
         *
         * @param string $entry_id Entry ID.
         *
         * @return ActionScheduler_LogEntry
         */
        abstract public function get_entry($entry_id);
        /**
         * Get action's logs.
         *
         * @param string $action_id Action ID.
         *
         * @return ActionScheduler_LogEntry[]
         */
        abstract public function get_logs($action_id);
        /**
         * Initialize.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Register callback for storing action.
         */
        public function hook_stored_action()
        {
        }
        /**
         * Unhook callback for storing action.
         */
        public function unhook_stored_action()
        {
        }
        /**
         * Log action stored.
         *
         * @param int $action_id Action ID.
         */
        public function log_stored_action($action_id)
        {
        }
        /**
         * Log action cancellation.
         *
         * @param int $action_id Action ID.
         */
        public function log_canceled_action($action_id)
        {
        }
        /**
         * Log action start.
         *
         * @param int    $action_id Action ID.
         * @param string $context Action execution context.
         */
        public function log_started_action($action_id, $context = '')
        {
        }
        /**
         * Log action completion.
         *
         * @param int                         $action_id Action ID.
         * @param null|ActionScheduler_Action $action Action.
         * @param string                      $context Action execution context.
         */
        public function log_completed_action($action_id, $action = \null, $context = '')
        {
        }
        /**
         * Log action failure.
         *
         * @param int       $action_id Action ID.
         * @param Exception $exception Exception.
         * @param string    $context Action execution context.
         */
        public function log_failed_action($action_id, \Exception $exception, $context = '')
        {
        }
        /**
         * Log action timeout.
         *
         * @param int    $action_id  Action ID.
         * @param string $timeout Timeout.
         */
        public function log_timed_out_action($action_id, $timeout)
        {
        }
        /**
         * Log unexpected shutdown.
         *
         * @param int     $action_id Action ID.
         * @param mixed[] $error     Error.
         */
        public function log_unexpected_shutdown($action_id, $error)
        {
        }
        /**
         * Log action reset.
         *
         * @param int $action_id Action ID.
         */
        public function log_reset_action($action_id)
        {
        }
        /**
         * Log ignored action.
         *
         * @param int    $action_id Action ID.
         * @param string $context Action execution context.
         */
        public function log_ignored_action($action_id, $context = '')
        {
        }
        /**
         * Log the failure of fetching the action.
         *
         * @param string         $action_id Action ID.
         * @param null|Exception $exception The exception which occurred when fetching the action. NULL by default for backward compatibility.
         */
        public function log_failed_fetch_action($action_id, ?\Exception $exception = \null)
        {
        }
        /**
         * Log the failure of scheduling the action's next instance.
         *
         * @param int       $action_id Action ID.
         * @param Exception $exception Exception object.
         */
        public function log_failed_schedule_next_instance($action_id, \Exception $exception)
        {
        }
        /**
         * Bulk add cancel action log entries.
         *
         * Implemented here for backward compatibility. Should be implemented in parent loggers
         * for more performant bulk logging.
         *
         * @param array $action_ids List of action ID.
         */
        public function bulk_log_cancel_actions($action_ids)
        {
        }
    }
    /**
     * Class ActionScheduler_Store_Deprecated
     *
     * @codeCoverageIgnore
     */
    abstract class ActionScheduler_Store_Deprecated
    {
        /**
         * Mark an action that failed to fetch correctly as failed.
         *
         * @since 2.2.6
         *
         * @param int $action_id The ID of the action.
         */
        public function mark_failed_fetch_action($action_id)
        {
        }
        /**
         * Add base hooks
         *
         * @since 2.2.6
         */
        protected static function hook()
        {
        }
        /**
         * Remove base hooks
         *
         * @since 2.2.6
         */
        protected static function unhook()
        {
        }
        /**
         * Get the site's local time.
         *
         * @deprecated 2.1.0
         * @return DateTimeZone
         */
        protected function get_local_timezone()
        {
        }
    }
    /**
     * Class ActionScheduler_Store
     *
     * @codeCoverageIgnore
     */
    abstract class ActionScheduler_Store extends \ActionScheduler_Store_Deprecated
    {
        const STATUS_COMPLETE = 'complete';
        const STATUS_PENDING = 'pending';
        const STATUS_RUNNING = 'in-progress';
        const STATUS_FAILED = 'failed';
        const STATUS_CANCELED = 'canceled';
        const DEFAULT_CLASS = 'ActionScheduler_wpPostStore';
        /**
         * ActionScheduler_Store instance.
         *
         * @var ActionScheduler_Store
         */
        private static $store = \null;
        /**
         * Maximum length of args.
         *
         * @var int
         */
        protected static $max_args_length = 191;
        /**
         * Save action.
         *
         * @param ActionScheduler_Action $action Action to save.
         * @param null|DateTime          $scheduled_date Optional Date of the first instance
         *                                               to store. Otherwise uses the first date of the action's
         *                                               schedule.
         *
         * @return int The action ID
         */
        abstract public function save_action(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null);
        /**
         * Get action.
         *
         * @param string $action_id Action ID.
         *
         * @return ActionScheduler_Action
         */
        abstract public function fetch_action($action_id);
        /**
         * Find an action.
         *
         * Note: the query ordering changes based on the passed 'status' value.
         *
         * @param string $hook Action hook.
         * @param array  $params Parameters of the action to find.
         *
         * @return string|null ID of the next action matching the criteria or NULL if not found.
         */
        public function find_action($hook, $params = array())
        {
        }
        /**
         * Query for action count or list of action IDs.
         *
         * @since 3.3.0 $query['status'] accepts array of statuses instead of a single status.
         *
         * @param array  $query {
         *      Query filtering options.
         *
         *      @type string       $hook             The name of the actions. Optional.
         *      @type string|array $status           The status or statuses of the actions. Optional.
         *      @type array        $args             The args array of the actions. Optional.
         *      @type DateTime     $date             The scheduled date of the action. Used in UTC timezone. Optional.
         *      @type string       $date_compare     Operator for selecting by $date param. Accepted values are '!=', '>', '>=', '<', '<=', '='. Defaults to '<='.
         *      @type DateTime     $modified         The last modified date of the action. Used in UTC timezone. Optional.
         *      @type string       $modified_compare Operator for comparing $modified param. Accepted values are '!=', '>', '>=', '<', '<=', '='. Defaults to '<='.
         *      @type string       $group            The group the action belongs to. Optional.
         *      @type bool|int     $claimed          TRUE to find claimed actions, FALSE to find unclaimed actions, an int to find a specific claim ID. Optional.
         *      @type int          $per_page         Number of results to return. Defaults to 5.
         *      @type int          $offset           The query pagination offset. Defaults to 0.
         *      @type int          $orderby          Accepted values are 'hook', 'group', 'modified', 'date' or 'none'. Defaults to 'date'.
         *      @type string       $order            Accepted values are 'ASC' or 'DESC'. Defaults to 'ASC'.
         * }
         * @param string $query_type Whether to select or count the results. Default, select.
         *
         * @return string|array|null The IDs of actions matching the query. Null on failure.
         */
        abstract public function query_actions($query = array(), $query_type = 'select');
        /**
         * Run query to get a single action ID.
         *
         * @since 3.3.0
         *
         * @see ActionScheduler_Store::query_actions for $query arg usage but 'per_page' and 'offset' can't be used.
         *
         * @param array $query Query parameters.
         *
         * @return int|null
         */
        public function query_action($query)
        {
        }
        /**
         * Get a count of all actions in the store, grouped by status
         *
         * @return array
         */
        abstract public function action_counts();
        /**
         * Get additional action counts.
         *
         * - add past-due actions
         *
         * @return array
         */
        public function extra_action_counts()
        {
        }
        /**
         * Cancel action.
         *
         * @param string $action_id Action ID.
         */
        abstract public function cancel_action($action_id);
        /**
         * Delete action.
         *
         * @param string $action_id Action ID.
         */
        abstract public function delete_action($action_id);
        /**
         * Get action's schedule or run timestamp.
         *
         * @param string $action_id Action ID.
         *
         * @return DateTime The date the action is schedule to run, or the date that it ran.
         */
        abstract public function get_date($action_id);
        /**
         * Make a claim.
         *
         * @param int           $max_actions Maximum number of actions to claim.
         * @param DateTime|null $before_date Claim only actions schedule before the given date. Defaults to now.
         * @param array         $hooks       Claim only actions with a hook or hooks.
         * @param string        $group       Claim only actions in the given group.
         *
         * @return ActionScheduler_ActionClaim
         */
        abstract public function stake_claim($max_actions = 10, ?\DateTime $before_date = \null, $hooks = array(), $group = '');
        /**
         * Get claim count.
         *
         * @return int
         */
        abstract public function get_claim_count();
        /**
         * Release the claim.
         *
         * @param ActionScheduler_ActionClaim $claim Claim object.
         */
        abstract public function release_claim(\ActionScheduler_ActionClaim $claim);
        /**
         * Un-claim the action.
         *
         * @param string $action_id Action ID.
         */
        abstract public function unclaim_action($action_id);
        /**
         * Mark action as failed.
         *
         * @param string $action_id Action ID.
         */
        abstract public function mark_failure($action_id);
        /**
         * Log action's execution.
         *
         * @param string $action_id Actoin ID.
         */
        abstract public function log_execution($action_id);
        /**
         * Mark action as complete.
         *
         * @param string $action_id Action ID.
         */
        abstract public function mark_complete($action_id);
        /**
         * Get action's status.
         *
         * @param string $action_id Action ID.
         * @return string
         */
        abstract public function get_status($action_id);
        /**
         * Get action's claim ID.
         *
         * @param string $action_id Action ID.
         * @return mixed
         */
        abstract public function get_claim_id($action_id);
        /**
         * Find actions by claim ID.
         *
         * @param string $claim_id Claim ID.
         * @return array
         */
        abstract public function find_actions_by_claim_id($claim_id);
        /**
         * Validate SQL operator.
         *
         * @param string $comparison_operator Operator.
         * @return string
         */
        protected function validate_sql_comparator($comparison_operator)
        {
        }
        /**
         * Get the time MySQL formatted date/time string for an action's (next) scheduled date.
         *
         * @param ActionScheduler_Action $action Action.
         * @param null|DateTime          $scheduled_date Action's schedule date (optional).
         * @return string
         */
        protected function get_scheduled_date_string(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Get the time MySQL formatted date/time string for an action's (next) scheduled date.
         *
         * @param ActionScheduler_Action|null $action Action.
         * @param null|DateTime               $scheduled_date Action's scheduled date (optional).
         * @return string
         */
        protected function get_scheduled_date_string_local(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Validate that we could decode action arguments.
         *
         * @param mixed $args      The decoded arguments.
         * @param int   $action_id The action ID.
         *
         * @throws ActionScheduler_InvalidActionException When the decoded arguments are invalid.
         */
        protected function validate_args($args, $action_id)
        {
        }
        /**
         * Validate a ActionScheduler_Schedule object.
         *
         * @param mixed $schedule  The unserialized ActionScheduler_Schedule object.
         * @param int   $action_id The action ID.
         *
         * @throws ActionScheduler_InvalidActionException When the schedule is invalid.
         */
        protected function validate_schedule($schedule, $action_id)
        {
        }
        /**
         * InnoDB indexes have a maximum size of 767 bytes by default, which is only 191 characters with utf8mb4.
         *
         * Previously, AS wasn't concerned about args length, as we used the (unindex) post_content column. However,
         * with custom tables, we use an indexed VARCHAR column instead.
         *
         * @param  ActionScheduler_Action $action Action to be validated.
         * @throws InvalidArgumentException When json encoded args is too long.
         */
        protected function validate_action(\ActionScheduler_Action $action)
        {
        }
        /**
         * Cancel pending actions by hook.
         *
         * @since 3.0.0
         *
         * @param string $hook Hook name.
         *
         * @return void
         */
        public function cancel_actions_by_hook($hook)
        {
        }
        /**
         * Cancel pending actions by group.
         *
         * @since 3.0.0
         *
         * @param string $group Group slug.
         *
         * @return void
         */
        public function cancel_actions_by_group($group)
        {
        }
        /**
         * Cancel a set of action IDs.
         *
         * @since 3.0.0
         *
         * @param int[] $action_ids List of action IDs.
         *
         * @return void
         */
        private function bulk_cancel_actions($action_ids)
        {
        }
        /**
         * Get status labels.
         *
         * @return array<string, string>
         */
        public function get_status_labels()
        {
        }
        /**
         * Check if there are any pending scheduled actions due to run.
         *
         * @return string
         */
        public function has_pending_actions_due()
        {
        }
        /**
         * Callable initialization function optionally overridden in derived classes.
         */
        public function init()
        {
        }
        /**
         * Callable function to mark an action as migrated optionally overridden in derived classes.
         *
         * @param int $action_id Action ID.
         */
        public function mark_migrated($action_id)
        {
        }
        /**
         * Flush all store caches.
         */
        public function flush_caches()
        {
        }
        /**
         * Get instance.
         *
         * @return ActionScheduler_Store
         */
        public static function instance()
        {
        }
    }
    /**
     * Class ActionScheduler_TimezoneHelper
     */
    abstract class ActionScheduler_TimezoneHelper
    {
        /**
         * DateTimeZone object.
         *
         * @var null|DateTimeZone
         */
        private static $local_timezone = \null;
        /**
         * Set a DateTime's timezone to the WordPress site's timezone, or a UTC offset
         * if no timezone string is available.
         *
         * @since  2.1.0
         *
         * @param DateTime $date Timestamp.
         * @return ActionScheduler_DateTime
         */
        public static function set_local_timezone(\DateTime $date)
        {
        }
        /**
         * Helper to retrieve the timezone string for a site until a WP core method exists
         * (see https://core.trac.wordpress.org/ticket/24730).
         *
         * Adapted from wc_timezone_string() and https://secure.php.net/manual/en/function.timezone-name-from-abbr.php#89155.
         *
         * If no timezone string is set, and its not possible to match the UTC offset set for the site to a timezone
         * string, then an empty string will be returned, and the UTC offset should be used to set a DateTime's
         * timezone.
         *
         * @since 2.1.0
         * @param bool $reset Unused.
         * @return string PHP timezone string for the site or empty if no timezone string is available.
         */
        protected static function get_local_timezone_string($reset = \false)
        {
        }
        /**
         * Get timezone offset in seconds.
         *
         * @since  2.1.0
         * @return float
         */
        protected static function get_local_timezone_offset()
        {
        }
        /**
         * Get local timezone.
         *
         * @param bool $reset Toggle to discard stored value.
         * @deprecated 2.1.0
         */
        public static function get_local_timezone($reset = \false)
        {
        }
    }
    /**
     * Class ActionScheduler_Action
     */
    class ActionScheduler_Action
    {
        /**
         * Action's hook.
         *
         * @var string
         */
        protected $hook = '';
        /**
         * Action's args.
         *
         * @var array<string, mixed>
         */
        protected $args = array();
        /**
         * Action's schedule.
         *
         * @var ActionScheduler_Schedule
         */
        protected $schedule = \null;
        /**
         * Action's group.
         *
         * @var string
         */
        protected $group = '';
        /**
         * Priorities are conceptually similar to those used for regular WordPress actions.
         * Like those, a lower priority takes precedence over a higher priority and the default
         * is 10.
         *
         * Unlike regular WordPress actions, the priority of a scheduled action is strictly an
         * integer and should be kept within the bounds 0-255 (anything outside the bounds will
         * be brought back into the acceptable range).
         *
         * @var int
         */
        protected $priority = 10;
        /**
         * Construct.
         *
         * @param string                        $hook Action's hook.
         * @param mixed[]                       $args Action's arguments.
         * @param null|ActionScheduler_Schedule $schedule Action's schedule.
         * @param string                        $group Action's group.
         */
        public function __construct($hook, array $args = array(), ?\ActionScheduler_Schedule $schedule = \null, $group = '')
        {
        }
        /**
         * Executes the action.
         *
         * If no callbacks are registered, an exception will be thrown and the action will not be
         * fired. This is useful to help detect cases where the code responsible for setting up
         * a scheduled action no longer exists.
         *
         * @throws Exception If no callbacks are registered for this action.
         */
        public function execute()
        {
        }
        /**
         * Set action's hook.
         *
         * @param string $hook Action's hook.
         */
        protected function set_hook($hook)
        {
        }
        /**
         * Get action's hook.
         */
        public function get_hook()
        {
        }
        /**
         * Set action's schedule.
         *
         * @param ActionScheduler_Schedule $schedule Action's schedule.
         */
        protected function set_schedule(\ActionScheduler_Schedule $schedule)
        {
        }
        /**
         * Action's schedule.
         *
         * @return ActionScheduler_Schedule
         */
        public function get_schedule()
        {
        }
        /**
         * Set action's args.
         *
         * @param mixed[] $args Action's arguments.
         */
        protected function set_args(array $args)
        {
        }
        /**
         * Get action's args.
         */
        public function get_args()
        {
        }
        /**
         * Section action's group.
         *
         * @param string $group Action's group.
         */
        protected function set_group($group)
        {
        }
        /**
         * Action's group.
         *
         * @return string
         */
        public function get_group()
        {
        }
        /**
         * Action has not finished.
         *
         * @return bool
         */
        public function is_finished()
        {
        }
        /**
         * Sets the priority of the action.
         *
         * @param int $priority Priority level (lower is higher priority). Should be in the range 0-255.
         *
         * @return void
         */
        public function set_priority($priority)
        {
        }
        /**
         * Gets the action priority.
         *
         * @return int
         */
        public function get_priority()
        {
        }
    }
    /**
     * Class ActionScheduler_FinishedAction
     */
    class ActionScheduler_FinishedAction extends \ActionScheduler_Action
    {
        /**
         * Execute action.
         */
        public function execute()
        {
        }
        /**
         * Get finished state.
         */
        public function is_finished()
        {
        }
    }
    /**
     * Class ActionScheduler_CanceledAction
     *
     * Stored action which was canceled and therefore acts like a finished action but should always return a null schedule,
     * regardless of schedule passed to its constructor.
     */
    class ActionScheduler_CanceledAction extends \ActionScheduler_FinishedAction
    {
        /**
         * Construct.
         *
         * @param string                        $hook Action's hook.
         * @param array                         $args Action's arguments.
         * @param null|ActionScheduler_Schedule $schedule Action's schedule.
         * @param string                        $group Action's group.
         */
        public function __construct($hook, array $args = array(), ?\ActionScheduler_Schedule $schedule = \null, $group = '')
        {
        }
    }
    /**
     * Class ActionScheduler_NullAction
     */
    class ActionScheduler_NullAction extends \ActionScheduler_Action
    {
        /**
         * Construct.
         *
         * @param string                        $hook Action hook.
         * @param mixed[]                       $args Action arguments.
         * @param null|ActionScheduler_Schedule $schedule Action schedule.
         */
        public function __construct($hook = '', array $args = array(), ?\ActionScheduler_Schedule $schedule = \null)
        {
        }
        /**
         * Execute action.
         */
        public function execute()
        {
        }
    }
    /**
     * Class ActionScheduler_DBLogger
     *
     * Action logs data table data store.
     *
     * @since 3.0.0
     */
    class ActionScheduler_DBLogger extends \ActionScheduler_Logger
    {
        /**
         * Add a record to an action log.
         *
         * @param int           $action_id Action ID.
         * @param string        $message Message to be saved in the log entry.
         * @param DateTime|null $date Timestamp of the log entry.
         *
         * @return int     The log entry ID.
         */
        public function log($action_id, $message, ?\DateTime $date = \null)
        {
        }
        /**
         * Retrieve an action log entry.
         *
         * @param int $entry_id Log entry ID.
         *
         * @return ActionScheduler_LogEntry
         */
        public function get_entry($entry_id)
        {
        }
        /**
         * Create an action log entry from a database record.
         *
         * @param object $record Log entry database record object.
         *
         * @return ActionScheduler_LogEntry
         */
        private function create_entry_from_db_record($record)
        {
        }
        /**
         * Retrieve an action's log entries from the database.
         *
         * @param int $action_id Action ID.
         *
         * @return ActionScheduler_LogEntry[]
         */
        public function get_logs($action_id)
        {
        }
        /**
         * Initialize the data store.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Delete the action logs for an action.
         *
         * @since 3.9.3 the logs will be deleted in batches of 100.
         * @param int $action_id Action ID.
         */
        public function clear_deleted_action_logs($action_id)
        {
        }
        /**
         * Delete the action logs batch for an action.
         *
         * @param int  $action_id      Action id.
         * @param int  $cutoff_log_id  Cutoff log ID. Retain logs generated after the cleanup begins. A value of -1 indicates the start of the cleanup.
         * @param int  $batch          The batch index is used solely for troubleshooting. Reviewing action arguments provides a clear understanding of progressive deletion.
         * @param int  $batch_size     Batch size.
         *
         * @return void
         */
        public function clear_deleted_action_logs_single_batch($action_id, $cutoff_log_id, $batch, $batch_size)
        {
        }
        /**
         * Bulk add cancel action log entries.
         *
         * @param array $action_ids List of action ID.
         */
        public function bulk_log_cancel_actions($action_ids)
        {
        }
    }
    /**
     * Class ActionScheduler_DBStore
     *
     * Action data table data store.
     *
     * @since 3.0.0
     */
    class ActionScheduler_DBStore extends \ActionScheduler_Store
    {
        /**
         * WordPress object cache group for resolved group IDs.
         */
        const GROUP_IDS_CACHE_GROUP = 'action_scheduler_groups';
        /**
         * Cache key used for the default (empty-slug) group, since wp_cache_* rejects empty string keys.
         */
        const GROUP_IDS_DEFAULT_CACHE_KEY = 'group:default';
        /**
         * Used to share information about the before_date property of claims internally.
         *
         * This is used in preference to passing the same information as a method param
         * for backwards-compatibility reasons.
         *
         * @var DateTime|null
         */
        private $claim_before_date = \null;
        /**
         * Maximum length of args.
         *
         * @var int
         */
        protected static $max_args_length = 8000;
        /**
         * Maximum length of index.
         *
         * @var int
         */
        protected static $max_index_length = 191;
        /**
         * List of claim filters.
         *
         * @var array
         */
        protected $claim_filters = array('group' => '', 'hooks' => '', 'exclude-groups' => '');
        /**
         * Initialize the data store
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Release keys left behind by custom terminal-status transitions, without deleting action history.
         *
         * @internal
         * @return void
         */
        public function release_stale_unique_action_keys()
        {
        }
        /**
         * Flush all store caches.
         */
        public function flush_caches()
        {
        }
        /**
         * Translate a group slug into a valid (non-empty) object cache key.
         *
         * @param string $slug Group slug.
         * @return string
         */
        private function get_group_cache_key(string $slug): string
        {
        }
        /**
         * Save an action, checks if this is a unique action before actually saving.
         *
         * @param ActionScheduler_Action $action         Action object.
         * @param DateTime|null          $scheduled_date Optional schedule date. Default null.
         *
         * @return int                  Action ID.
         * @throws RuntimeException     Throws exception when saving the action fails.
         */
        public function save_unique_action(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Save an action. Can save duplicate action as well, prefer using `save_unique_action` instead.
         *
         * @param ActionScheduler_Action $action Action object.
         * @param DateTime|null          $scheduled_date Optional schedule date. Default null.
         *
         * @return int Action ID.
         * @throws RuntimeException     Throws exception when saving the action fails.
         */
        public function save_action(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Save an action.
         *
         * @param ActionScheduler_Action $action Action object.
         * @param ?DateTime              $date Optional schedule date. Default null.
         * @param bool                   $unique Whether the action should be unique.
         *
         * @return int Action ID.
         * @throws \RuntimeException     Throws exception when saving the action fails.
         */
        private function save_action_to_db(\ActionScheduler_Action $action, ?\DateTime $date = \null, $unique = \false)
        {
        }
        /**
         * Helper function to build insert query.
         *
         * @param array $data Row data for action.
         * @param bool  $unique Whether the action should be unique.
         *
         * @return string Insert query.
         */
        private function build_insert_sql(array $data, $unique)
        {
        }
        /**
         * Helper method to build where clause for action insert statement.
         *
         * @param array  $data Row data for action.
         * @param string $table_name Action table name.
         * @param bool   $unique Where action should be unique.
         *
         * @return string Where clause to be used with insert.
         */
        private function build_where_clause_for_insert($data, $table_name, $unique)
        {
        }
        /**
         * Helper method to get $wpdb->prepare placeholder for a given column name.
         *
         * @param string $column_name Name of column in actions table.
         *
         * @return string Placeholder to use for given column.
         */
        private function get_placeholder_for_column($column_name)
        {
        }
        /**
         * Generate the versioned identity key for a unique action.
         *
         * Scheduling details and priority are intentionally excluded to preserve the existing uniqueness contract.
         *
         * @param ActionScheduler_Action $action Action object.
         * @return string
         * @throws \RuntimeException If the action identity cannot be encoded.
         */
        private function get_unique_action_key(\ActionScheduler_Action $action)
        {
        }
        /**
         * Generate a hash from json_encoded $args using MD5 as this isn't for security.
         *
         * @param string $args JSON encoded action args.
         * @return string
         */
        protected function hash_args($args)
        {
        }
        /**
         * Get action args query param value from action args.
         *
         * @param array $args Action args.
         * @return string
         */
        protected function get_args_for_query($args)
        {
        }
        /**
         * Get a group's ID based on its name/slug.
         *
         * @param string|array $slugs                The string name of a group, or names for several groups.
         * @param bool         $create_if_not_exists Whether to create the group if it does not already exist. Default, true - create the group.
         *
         * @return int[] The group IDs, if they exist or were successfully created. May be empty.
         */
        protected function get_group_ids($slugs, $create_if_not_exists = \true)
        {
        }
        /**
         * Create an action group.
         *
         * @param string $slug Group slug.
         *
         * @return int Group ID.
         */
        protected function create_group($slug)
        {
        }
        /**
         * Retrieve an action.
         *
         * @param int $action_id Action ID.
         *
         * @return ActionScheduler_Action
         */
        public function fetch_action($action_id)
        {
        }
        /**
         * Create a null action.
         *
         * @return ActionScheduler_NullAction
         */
        protected function get_null_action()
        {
        }
        /**
         * Create an action from a database record.
         *
         * @param object $data Action database record.
         *
         * @return ActionScheduler_Action|ActionScheduler_CanceledAction|ActionScheduler_FinishedAction
         */
        protected function make_action_from_db_record($data)
        {
        }
        /**
         * Returns the SQL statement to query (or count) actions.
         *
         * @since 3.3.0 $query['status'] accepts array of statuses instead of a single status.
         *
         * @param array  $query Filtering options.
         * @param string $select_or_count  Whether the SQL should select and return the IDs or just the row count.
         *
         * @return string SQL statement already properly escaped.
         * @throws \InvalidArgumentException If the query is invalid.
         * @throws \RuntimeException When "unknown partial args matching value".
         */
        protected function get_query_actions_sql(array $query, $select_or_count = 'select')
        {
        }
        /**
         * Query for action count or list of action IDs.
         *
         * @since 3.3.0 $query['status'] accepts array of statuses instead of a single status.
         *
         * @see ActionScheduler_Store::query_actions for $query arg usage.
         *
         * @param array  $query      Query filtering options.
         * @param string $query_type Whether to select or count the results. Defaults to select.
         *
         * @return string|array|null The IDs of actions matching the query. Null on failure.
         */
        public function query_actions($query = array(), $query_type = 'select')
        {
        }
        /**
         * Get a count of all actions in the store, grouped by status.
         *
         * @return array Set of 'status' => int $count pairs for statuses with 1 or more actions of that status.
         */
        public function action_counts()
        {
        }
        /**
         * Cancel an action.
         *
         * @param int $action_id Action ID.
         *
         * @return void
         * @throws \InvalidArgumentException If the action update failed.
         */
        public function cancel_action($action_id)
        {
        }
        /**
         * Cancel pending actions by hook.
         *
         * @since 3.0.0
         *
         * @param string $hook Hook name.
         *
         * @return void
         */
        public function cancel_actions_by_hook($hook)
        {
        }
        /**
         * Cancel pending actions by group.
         *
         * @param string $group Group slug.
         *
         * @return void
         */
        public function cancel_actions_by_group($group)
        {
        }
        /**
         * Bulk cancel actions.
         *
         * @since 3.0.0
         *
         * @param array $query_args Query parameters.
         */
        protected function bulk_cancel_actions($query_args)
        {
        }
        /**
         * Delete an action.
         *
         * @param int $action_id Action ID.
         * @throws \InvalidArgumentException If the action deletion failed.
         */
        public function delete_action($action_id)
        {
        }
        /**
         * Get the schedule date for an action.
         *
         * @param string $action_id Action ID.
         *
         * @return \DateTime The local date the action is scheduled to run, or the date that it ran.
         */
        public function get_date($action_id)
        {
        }
        /**
         * Get the GMT schedule date for an action.
         *
         * @param int $action_id Action ID.
         *
         * @throws \InvalidArgumentException If action cannot be identified.
         * @return \DateTime The GMT date the action is scheduled to run, or the date that it ran.
         */
        protected function get_date_gmt($action_id)
        {
        }
        /**
         * Stake a claim on actions.
         *
         * @param int           $max_actions Maximum number of action to include in claim.
         * @param DateTime|null $before_date Jobs must be schedule before this date. Defaults to now.
         * @param array         $hooks Hooks to filter for.
         * @param string        $group Group to filter for.
         *
         * @return ActionScheduler_ActionClaim
         */
        public function stake_claim($max_actions = 10, ?\DateTime $before_date = \null, $hooks = array(), $group = '')
        {
        }
        /**
         * Generate a new action claim.
         *
         * @return int Claim ID.
         */
        protected function generate_claim_id()
        {
        }
        /**
         * Set a claim filter.
         *
         * @param string $filter_name Claim filter name.
         * @param mixed  $filter_values Values to filter.
         * @return void
         */
        public function set_claim_filter($filter_name, $filter_values)
        {
        }
        /**
         * Get the claim filter value.
         *
         * @param string $filter_name Claim filter name.
         * @return mixed
         */
        public function get_claim_filter($filter_name)
        {
        }
        /**
         * Mark actions claimed.
         *
         * @param string        $claim_id Claim Id.
         * @param int           $limit Number of action to include in claim.
         * @param DateTime|null $before_date Should use UTC timezone.
         * @param array         $hooks Hooks to filter for.
         * @param string        $group Group to filter for.
         *
         * @return int The number of actions that were claimed.
         * @throws \InvalidArgumentException Throws InvalidArgumentException if group doesn't exist.
         * @throws \RuntimeException Throws RuntimeException if unable to claim action.
         */
        protected function claim_actions($claim_id, $limit, ?\DateTime $before_date = \null, $hooks = array(), $group = '')
        {
        }
        /**
         * Determines whether the database supports using SKIP LOCKED. This logic mimicks the $wpdb::has_cap() logic.
         *
         * SKIP_LOCKED support was added to MariaDB in 10.6.0 and to MySQL in 8.0.1
         *
         * @return bool
         */
        private function db_supports_skip_locked()
        {
        }
        /**
         * Get the number of active claims.
         *
         * @return int
         */
        public function get_claim_count()
        {
        }
        /**
         * Return an action's claim ID, as stored in the claim_id column.
         *
         * @param string $action_id Action ID.
         * @return mixed
         */
        public function get_claim_id($action_id)
        {
        }
        /**
         * Retrieve the action IDs of action in a claim.
         *
         * @param  int $claim_id Claim ID.
         * @return int[]
         */
        public function find_actions_by_claim_id($claim_id)
        {
        }
        /**
         * Release pending actions from a claim and delete the claim.
         *
         * @param ActionScheduler_ActionClaim $claim Claim object.
         * @throws \RuntimeException When unable to release actions from claim.
         */
        public function release_claim(\ActionScheduler_ActionClaim $claim)
        {
        }
        /**
         * Remove the claim from an action.
         *
         * @param int $action_id Action ID.
         *
         * @return void
         */
        public function unclaim_action($action_id)
        {
        }
        /**
         * Mark an action as failed.
         *
         * @param int $action_id Action ID.
         * @throws \InvalidArgumentException Throw an exception if action was not updated.
         */
        public function mark_failure($action_id)
        {
        }
        /**
         * Add execution message to action log.
         *
         * @throws Exception If the action status cannot be updated to self::STATUS_RUNNING ('in-progress').
         *
         * @param int $action_id Action ID.
         *
         * @return void
         */
        public function log_execution($action_id)
        {
        }
        /**
         * Mark an action as complete.
         *
         * @param int $action_id Action ID.
         *
         * @return void
         * @throws \InvalidArgumentException Throw an exception if action was not updated.
         */
        public function mark_complete($action_id)
        {
        }
        /**
         * Get an action's status.
         *
         * @param int $action_id Action ID.
         *
         * @return string
         * @throws \InvalidArgumentException Throw an exception if not status was found for action_id.
         * @throws \RuntimeException Throw an exception if action status could not be retrieved.
         */
        public function get_status($action_id)
        {
        }
    }
    /**
     * Class ActionScheduler_HybridStore
     *
     * A wrapper around multiple stores that fetches data from both.
     *
     * @since 3.0.0
     */
    class ActionScheduler_HybridStore extends \ActionScheduler_Store
    {
        const DEMARKATION_OPTION = 'action_scheduler_hybrid_store_demarkation';
        /**
         * Primary store instance.
         *
         * @var ActionScheduler_Store
         */
        private $primary_store;
        /**
         * Secondary store instance.
         *
         * @var ActionScheduler_Store
         */
        private $secondary_store;
        /**
         * Runner instance.
         *
         * @var Action_Scheduler\Migration\Runner
         */
        private $migration_runner;
        /**
         * The dividing line between IDs of actions created
         * by the primary and secondary stores.
         *
         * @var int
         *
         * Methods that accept an action ID will compare the ID against
         * this to determine which store will contain that ID. In almost
         * all cases, the ID should come from the primary store, but if
         * client code is bypassing the API functions and fetching IDs
         * from elsewhere, then there is a chance that an unmigrated ID
         * might be requested.
         */
        private $demarkation_id = 0;
        /**
         * ActionScheduler_HybridStore constructor.
         *
         * @param Config|null $config Migration config object.
         */
        public function __construct(?\Action_Scheduler\Migration\Config $config = \null)
        {
        }
        /**
         * Initialize the table data store tables.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Flush all store caches.
         */
        public function flush_caches()
        {
        }
        /**
         * When the actions table is created, set its autoincrement
         * value to be one higher than the posts table to ensure that
         * there are no ID collisions.
         *
         * @param string $table_name Table name.
         * @param string $table_suffix Suffix of table name.
         *
         * @return void
         * @codeCoverageIgnore
         */
        public function set_autoincrement($table_name, $table_suffix)
        {
        }
        /**
         * Store the demarkation id in WP options.
         *
         * @param int $id The ID to set as the demarkation point between the two stores
         *                Leave null to use the next ID from the WP posts table.
         *
         * @return int The new ID.
         *
         * @codeCoverageIgnore
         */
        private function set_demarkation_id($id = \null)
        {
        }
        /**
         * Find the first matching action from the secondary store.
         * If it exists, migrate it to the primary store immediately.
         * After it migrates, the secondary store will logically contain
         * the next matching action, so return the result thence.
         *
         * @param string $hook Action's hook.
         * @param array  $params Action's arguments.
         *
         * @return string
         */
        public function find_action($hook, $params = array())
        {
        }
        /**
         * Find actions matching the query in the secondary source first.
         * If any are found, migrate them immediately. Then the secondary
         * store will contain the canonical results.
         *
         * @param array  $query Query arguments.
         * @param string $query_type Whether to select or count the results. Default, select.
         *
         * @return int[]
         */
        public function query_actions($query = array(), $query_type = 'select')
        {
        }
        /**
         * Get a count of all actions in the store, grouped by status
         *
         * @return array Set of 'status' => int $count pairs for statuses with 1 or more actions of that status.
         */
        public function action_counts()
        {
        }
        /**
         * If any actions would have been claimed by the secondary store,
         * migrate them immediately, then ask the primary store for the
         * canonical claim.
         *
         * @param int           $max_actions Maximum number of actions to claim.
         * @param null|DateTime $before_date Latest timestamp of actions to claim.
         * @param string[]      $hooks Hook of actions to claim.
         * @param string        $group Group of actions to claim.
         *
         * @return ActionScheduler_ActionClaim
         */
        public function stake_claim($max_actions = 10, ?\DateTime $before_date = \null, $hooks = array(), $group = '')
        {
        }
        /**
         * Migrate a list of actions to the table data store.
         *
         * @param array $action_ids List of action IDs.
         */
        private function migrate($action_ids)
        {
        }
        /**
         * Save an action to the primary store.
         *
         * @param ActionScheduler_Action $action Action object to be saved.
         * @param DateTime|null          $date Optional. Schedule date. Default null.
         *
         * @return int The action ID
         */
        public function save_action(\ActionScheduler_Action $action, ?\DateTime $date = \null)
        {
        }
        /**
         * Retrieve an existing action whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function fetch_action($action_id)
        {
        }
        /**
         * Cancel an existing action whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function cancel_action($action_id)
        {
        }
        /**
         * Delete an existing action whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function delete_action($action_id)
        {
        }
        /**
         * Get the schedule date an existing action whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function get_date($action_id)
        {
        }
        /**
         * Mark an existing action as failed whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function mark_failure($action_id)
        {
        }
        /**
         * Log the execution of an existing action whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function log_execution($action_id)
        {
        }
        /**
         * Mark an existing action complete whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function mark_complete($action_id)
        {
        }
        /**
         * Get an existing action status whether migrated or not.
         *
         * @param int $action_id Action ID.
         */
        public function get_status($action_id)
        {
        }
        /**
         * Return which store an action is stored in.
         *
         * @param int  $action_id ID of the action.
         * @param bool $primary_first Optional flag indicating search the primary store first.
         * @return ActionScheduler_Store
         */
        protected function get_store_from_action_id($action_id, $primary_first = \false)
        {
        }
        /**
         * * * * * * * * * * * * * * * * * * * * * * * * * * *
         * All claim-related functions should operate solely
         * on the primary store.
         * * * * * * * * * * * * * * * * * * * * * * * * * * *
         */
        /**
         * Get the claim count from the table data store.
         */
        public function get_claim_count()
        {
        }
        /**
         * Retrieve the claim ID for an action from the table data store.
         *
         * @param int $action_id Action ID.
         */
        public function get_claim_id($action_id)
        {
        }
        /**
         * Release a claim in the table data store on any pending actions.
         *
         * @param ActionScheduler_ActionClaim $claim Claim object.
         */
        public function release_claim(\ActionScheduler_ActionClaim $claim)
        {
        }
        /**
         * Release claims on an action in the table data store.
         *
         * @param int $action_id Action ID.
         */
        public function unclaim_action($action_id)
        {
        }
        /**
         * Retrieve a list of action IDs by claim.
         *
         * @param int $claim_id Claim ID.
         */
        public function find_actions_by_claim_id($claim_id)
        {
        }
    }
    /**
     * Class ActionScheduler_wpCommentLogger
     */
    class ActionScheduler_wpCommentLogger extends \ActionScheduler_Logger
    {
        const AGENT = 'ActionScheduler';
        const TYPE = 'action_log';
        /**
         * Create log entry.
         *
         * @param string        $action_id Action ID.
         * @param string        $message   Action log's message.
         * @param DateTime|null $date      Action log's timestamp.
         *
         * @return string The log entry ID
         */
        public function log($action_id, $message, ?\DateTime $date = \null)
        {
        }
        /**
         * Create comment.
         *
         * @param int      $action_id Action ID.
         * @param string   $message Action log's message.
         * @param DateTime $date Action log entry's timestamp.
         */
        protected function create_wp_comment($action_id, $message, \DateTime $date)
        {
        }
        /**
         * Get single log entry for action.
         *
         * @param string $entry_id Entry ID.
         *
         * @return ActionScheduler_LogEntry
         */
        public function get_entry($entry_id)
        {
        }
        /**
         * Get action's logs.
         *
         * @param string $action_id Action ID.
         *
         * @return ActionScheduler_LogEntry[]
         */
        public function get_logs($action_id)
        {
        }
        /**
         * Get comment.
         *
         * @param int $comment_id Comment ID.
         */
        protected function get_comment($comment_id)
        {
        }
        /**
         * Filter comment queries.
         *
         * @param WP_Comment_Query $query Comment query object.
         */
        public function filter_comment_queries($query)
        {
        }
        /**
         * Filter comment queries.
         *
         * @param array            $clauses Query's clauses.
         * @param WP_Comment_Query $query Query object.
         *
         * @return array
         */
        public function filter_comment_query_clauses($clauses, $query)
        {
        }
        /**
         * Make sure Action Scheduler logs are excluded from comment feeds, which use WP_Query, not
         * the WP_Comment_Query class handled by @see self::filter_comment_queries().
         *
         * @param string   $where Query's `where` clause.
         * @param WP_Query $query Query object.
         *
         * @return string
         */
        public function filter_comment_feed($where, $query)
        {
        }
        /**
         * Return a SQL clause to exclude Action Scheduler comments.
         *
         * @return string
         */
        protected function get_where_clause()
        {
        }
        /**
         * Remove action log entries from wp_count_comments()
         *
         * @param array $stats   Comment count.
         * @param int   $post_id Post ID.
         *
         * @return object
         */
        public function filter_comment_count($stats, $post_id)
        {
        }
        /**
         * Retrieve the comment counts from our cache, or the database if the cached version isn't set.
         *
         * @return object
         */
        protected function get_comment_count()
        {
        }
        /**
         * Delete comment count cache whenever there is new comment or the status of a comment changes. Cache
         * will be regenerated next time ActionScheduler_wpCommentLogger::filter_comment_count() is called.
         */
        public function delete_comment_count_cache()
        {
        }
        /**
         * Initialize.
         *
         * @codeCoverageIgnore
         */
        public function init()
        {
        }
        /**
         * Defer comment counting.
         */
        public function disable_comment_counting()
        {
        }
        /**
         * Enable comment counting.
         */
        public function enable_comment_counting()
        {
        }
    }
    /**
     * Class ActionScheduler_wpPostStore
     */
    class ActionScheduler_wpPostStore extends \ActionScheduler_Store
    {
        const POST_TYPE = 'scheduled-action';
        const GROUP_TAXONOMY = 'action-group';
        const SCHEDULE_META_KEY = '_action_manager_schedule';
        const DEPENDENCIES_MET = 'as-post-store-dependencies-met';
        /**
         * Used to share information about the before_date property of claims internally.
         *
         * This is used in preference to passing the same information as a method param
         * for backwards-compatibility reasons.
         *
         * @var DateTime|null
         */
        private $claim_before_date = \null;
        /**
         * Local Timezone.
         *
         * @var DateTimeZone
         */
        protected $local_timezone = \null;
        /**
         * Save action.
         *
         * @param ActionScheduler_Action $action Scheduled Action.
         * @param DateTime|null          $scheduled_date Scheduled Date.
         *
         * @throws RuntimeException Throws an exception if the action could not be saved.
         * @return int
         */
        public function save_action(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Create post array.
         *
         * @param ActionScheduler_Action $action Scheduled Action.
         * @param DateTime|null          $scheduled_date Scheduled Date.
         *
         * @return array Returns an array of post data.
         */
        protected function create_post_array(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null)
        {
        }
        /**
         * Save post array.
         *
         * @param array $post_array Post array.
         * @return int Returns the post ID.
         * @throws RuntimeException Throws an exception if the action could not be saved.
         */
        protected function save_post_array($post_array)
        {
        }
        /**
         * Filter insert post data.
         *
         * @param array $postdata Post data to filter.
         *
         * @return array
         */
        public function filter_insert_post_data($postdata)
        {
        }
        /**
         * Create a (probably unique) post name for scheduled actions in a more performant manner than wp_unique_post_slug().
         *
         * When an action's post status is transitioned to something other than 'draft', 'pending' or 'auto-draft, like 'publish'
         * or 'failed' or 'trash', WordPress will find a unique slug (stored in post_name column) using the wp_unique_post_slug()
         * function. This is done to ensure URL uniqueness. The approach taken by wp_unique_post_slug() is to iterate over existing
         * post_name values that match, and append a number 1 greater than the largest. This makes sense when manually creating a
         * post from the Edit Post screen. It becomes a bottleneck when automatically processing thousands of actions, with a
         * database containing thousands of related post_name values.
         *
         * WordPress 5.1 introduces the 'pre_wp_unique_post_slug' filter for plugins to address this issue.
         *
         * We can short-circuit WordPress's wp_unique_post_slug() approach using the 'pre_wp_unique_post_slug' filter. This
         * method is available to be used as a callback on that filter. It provides a more scalable approach to generating a
         * post_name/slug that is probably unique. Because Action Scheduler never actually uses the post_name field, or an
         * action's slug, being probably unique is good enough.
         *
         * For more backstory on this issue, see:
         * - https://github.com/woocommerce/action-scheduler/issues/44 and
         * - https://core.trac.wordpress.org/ticket/21112
         *
         * @param string $override_slug Short-circuit return value.
         * @param string $slug          The desired slug (post_name).
         * @param int    $post_ID       Post ID.
         * @param string $post_status   The post status.
         * @param string $post_type     Post type.
         * @return string
         */
        public function set_unique_post_slug($override_slug, $slug, $post_ID, $post_status, $post_type)
        {
        }
        /**
         * Save post schedule.
         *
         * @param int    $post_id  Post ID of the scheduled action.
         * @param string $schedule Schedule to save.
         *
         * @return void
         */
        protected function save_post_schedule($post_id, $schedule)
        {
        }
        /**
         * Save action group.
         *
         * @param int    $post_id Post ID.
         * @param string $group   Group to save.
         * @return void
         */
        protected function save_action_group($post_id, $group)
        {
        }
        /**
         * Fetch actions.
         *
         * @param int $action_id Action ID.
         * @return object
         */
        public function fetch_action($action_id)
        {
        }
        /**
         * Get post.
         *
         * @param string $action_id - Action ID.
         * @return WP_Post|null
         */
        protected function get_post($action_id)
        {
        }
        /**
         * Get NULL action.
         *
         * @return ActionScheduler_NullAction
         */
        protected function get_null_action()
        {
        }
        /**
         * Make action from post.
         *
         * @param WP_Post $post Post object.
         * @return WP_Post
         */
        protected function make_action_from_post($post)
        {
        }
        /**
         * Read a scheduled action's schedule from post meta without instantiating unexpected classes.
         *
         * Using get_post_meta() would run the stored blob through maybe_unserialize(), instantiating
         * whatever classes it names before we can vet them. Instead we read the raw serialized value and
         * hand it to ActionScheduler_ScheduleDeserializer, which only instantiates a valid schedule (and its
         * vetted supporting classes). @see https://github.com/woocommerce/action-scheduler/issues/1318
         *
         * @param int $post_id Post ID of the scheduled action.
         * @return mixed The schedule object, false if unusable, or the raw meta value when it is not a
         *               serialized object (left for validate_schedule() to reject, as before).
         */
        protected function get_schedule_from_post_meta($post_id)
        {
        }
        /**
         * Get action status by post status.
         *
         * @param string $post_status Post status.
         *
         * @throws InvalidArgumentException Throw InvalidArgumentException if $post_status not in known status fields returned by $this->get_status_labels().
         * @return string
         */
        protected function get_action_status_by_post_status($post_status)
        {
        }
        /**
         * Get post status by action status.
         *
         * @param string $action_status Action status.
         *
         * @throws InvalidArgumentException Throws InvalidArgumentException if $post_status not in known status fields returned by $this->get_status_labels().
         * @return string
         */
        protected function get_post_status_by_action_status($action_status)
        {
        }
        /**
         * Returns the SQL statement to query (or count) actions.
         *
         * @param array  $query            - Filtering options.
         * @param string $select_or_count  - Whether the SQL should select and return the IDs or just the row count.
         *
         * @throws InvalidArgumentException - Throw InvalidArgumentException if $select_or_count not count or select.
         * @return string SQL statement. The returned SQL is already properly escaped.
         */
        protected function get_query_actions_sql(array $query, $select_or_count = 'select')
        {
        }
        /**
         * Query for action count or list of action IDs.
         *
         * @since 3.3.0 $query['status'] accepts array of statuses instead of a single status.
         *
         * @see ActionScheduler_Store::query_actions for $query arg usage.
         *
         * @param array  $query      Query filtering options.
         * @param string $query_type Whether to select or count the results. Defaults to select.
         *
         * @return string|array|null The IDs of actions matching the query. Null on failure.
         */
        public function query_actions($query = array(), $query_type = 'select')
        {
        }
        /**
         * Get a count of all actions in the store, grouped by status
         *
         * @return array
         */
        public function action_counts()
        {
        }
        /**
         * Cancel action.
         *
         * @param int $action_id Action ID.
         *
         * @throws InvalidArgumentException If $action_id is not identified.
         */
        public function cancel_action($action_id)
        {
        }
        /**
         * Delete action.
         *
         * @param int $action_id Action ID.
         * @return void
         * @throws InvalidArgumentException If action is not identified.
         */
        public function delete_action($action_id)
        {
        }
        /**
         * Get date for claim id.
         *
         * @param int $action_id Action ID.
         * @return ActionScheduler_DateTime The date the action is schedule to run, or the date that it ran.
         */
        public function get_date($action_id)
        {
        }
        /**
         * Get Date GMT.
         *
         * @param int $action_id Action ID.
         *
         * @throws InvalidArgumentException If $action_id is not identified.
         * @return ActionScheduler_DateTime The date the action is schedule to run, or the date that it ran.
         */
        public function get_date_gmt($action_id)
        {
        }
        /**
         * Stake claim.
         *
         * @param int           $max_actions Maximum number of actions.
         * @param DateTime|null $before_date Jobs must be schedule before this date. Defaults to now.
         * @param array         $hooks       Claim only actions with a hook or hooks.
         * @param string        $group       Claim only actions in the given group.
         *
         * @return ActionScheduler_ActionClaim
         * @throws RuntimeException When there is an error staking a claim.
         * @throws InvalidArgumentException When the given group is not valid.
         */
        public function stake_claim($max_actions = 10, ?\DateTime $before_date = \null, $hooks = array(), $group = '')
        {
        }
        /**
         * Get claim count.
         *
         * @return int
         */
        public function get_claim_count()
        {
        }
        /**
         * Generate claim id.
         *
         * @return string
         */
        protected function generate_claim_id()
        {
        }
        /**
         * Claim actions.
         *
         * @param string        $claim_id    Claim ID.
         * @param int           $limit       Limit.
         * @param DateTime|null $before_date Should use UTC timezone.
         * @param array         $hooks       Claim only actions with a hook or hooks.
         * @param string        $group       Claim only actions in the given group.
         *
         * @return int The number of actions that were claimed.
         * @throws RuntimeException  When there is a database error.
         */
        protected function claim_actions($claim_id, $limit, ?\DateTime $before_date = \null, $hooks = array(), $group = '')
        {
        }
        /**
         * Get IDs of actions within a certain group and up to a certain date/time.
         *
         * @param string   $group The group to use in finding actions.
         * @param int      $limit The number of actions to retrieve.
         * @param DateTime $date  DateTime object representing cutoff time for actions. Actions retrieved will be
         *                        up to and including this DateTime.
         *
         * @return array IDs of actions in the appropriate group and before the appropriate time.
         * @throws InvalidArgumentException When the group does not exist.
         */
        protected function get_actions_by_group($group, $limit, \DateTime $date)
        {
        }
        /**
         * Find actions by claim ID.
         *
         * @param string $claim_id Claim ID.
         * @return array
         */
        public function find_actions_by_claim_id($claim_id)
        {
        }
        /**
         * Release pending actions from a claim.
         *
         * @param ActionScheduler_ActionClaim $claim Claim object to release.
         * @return void
         * @throws RuntimeException When the claim is not unlocked.
         */
        public function release_claim(\ActionScheduler_ActionClaim $claim)
        {
        }
        /**
         * Unclaim action.
         *
         * @param string $action_id Action ID.
         * @throws RuntimeException When unable to unlock claim on action ID.
         */
        public function unclaim_action($action_id)
        {
        }
        /**
         * Mark failure on action.
         *
         * @param int $action_id Action ID.
         *
         * @return void
         * @throws RuntimeException When unable to mark failure on action ID.
         */
        public function mark_failure($action_id)
        {
        }
        /**
         * Return an action's claim ID, as stored in the post password column
         *
         * @param int $action_id Action ID.
         * @return mixed
         */
        public function get_claim_id($action_id)
        {
        }
        /**
         * Return an action's status, as stored in the post status column
         *
         * @param int $action_id Action ID.
         *
         * @return mixed
         * @throws InvalidArgumentException When the action ID is invalid.
         */
        public function get_status($action_id)
        {
        }
        /**
         * Get post column
         *
         * @param string $action_id Action ID.
         * @param string $column_name Column Name.
         *
         * @return string|null
         */
        private function get_post_column($action_id, $column_name)
        {
        }
        /**
         * Log Execution.
         *
         * @throws Exception If the action status cannot be updated to self::STATUS_RUNNING ('in-progress').
         *
         * @param string $action_id Action ID.
         */
        public function log_execution($action_id)
        {
        }
        /**
         * Record that an action was completed.
         *
         * @param string $action_id ID of the completed action.
         *
         * @throws InvalidArgumentException When the action ID is invalid.
         * @throws RuntimeException         When there was an error executing the action.
         */
        public function mark_complete($action_id)
        {
        }
        /**
         * Mark action as migrated when there is an error deleting the action.
         *
         * @param int $action_id Action ID.
         */
        public function mark_migrated($action_id)
        {
        }
        /**
         * Determine whether the post store can be migrated.
         *
         * @param [type] $setting - Setting value.
         * @return bool
         */
        public function migration_dependencies_met($setting)
        {
        }
        /**
         * InnoDB indexes have a maximum size of 767 bytes by default, which is only 191 characters with utf8mb4.
         *
         * Previously, AS wasn't concerned about args length, as we used the (unindex) post_content column. However,
         * as we prepare to move to custom tables, and can use an indexed VARCHAR column instead, we want to warn
         * developers of this impending requirement.
         *
         * @param ActionScheduler_Action $action Action object.
         */
        protected function validate_action(\ActionScheduler_Action $action)
        {
        }
        /**
         * (@codeCoverageIgnore)
         */
        public function init()
        {
        }
    }
    /**
     * Class ActionScheduler_wpPostStore_PostStatusRegistrar
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_wpPostStore_PostStatusRegistrar
    {
        /**
         * Registrar.
         */
        public function register()
        {
        }
        /**
         * Build the args array for the post type definition
         *
         * @return array
         */
        protected function post_status_args()
        {
        }
        /**
         * Build the args array for the post type definition
         *
         * @return array
         */
        protected function post_status_failed_labels()
        {
        }
        /**
         * Build the args array for the post type definition
         *
         * @return array
         */
        protected function post_status_running_labels()
        {
        }
    }
    /**
     * Class ActionScheduler_wpPostStore_PostTypeRegistrar
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_wpPostStore_PostTypeRegistrar
    {
        /**
         * Registrar.
         */
        public function register()
        {
        }
        /**
         * Build the args array for the post type definition
         *
         * @return array
         */
        protected function post_type_args()
        {
        }
    }
    /**
     * Class ActionScheduler_wpPostStore_TaxonomyRegistrar
     *
     * @codeCoverageIgnore
     */
    class ActionScheduler_wpPostStore_TaxonomyRegistrar
    {
        /**
         * Registrar.
         */
        public function register()
        {
        }
        /**
         * Get taxonomy arguments.
         */
        protected function taxonomy_args()
        {
        }
    }
}
namespace Action_Scheduler\Migration {
    /**
     * Class ActionMigrator
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class ActionMigrator
    {
        /**
         * Source store instance.
         *
         * @var ActionScheduler_Store
         */
        private $source;
        /**
         * Destination store instance.
         *
         * @var ActionScheduler_Store
         */
        private $destination;
        /**
         * LogMigrator instance.
         *
         * @var LogMigrator
         */
        private $log_migrator;
        /**
         * ActionMigrator constructor.
         *
         * @param \ActionScheduler_Store $source_store Source store object.
         * @param \ActionScheduler_Store $destination_store Destination store object.
         * @param LogMigrator            $log_migrator Log migrator object.
         */
        public function __construct(\ActionScheduler_Store $source_store, \ActionScheduler_Store $destination_store, \Action_Scheduler\Migration\LogMigrator $log_migrator)
        {
        }
        /**
         * Migrate an action.
         *
         * @param int $source_action_id Action ID.
         *
         * @return int 0|new action ID
         * @throws \RuntimeException When unable to delete action from the source store.
         */
        public function migrate($source_action_id)
        {
        }
    }
}
namespace {
    /**
     * Class ActionScheduler_DBStoreMigrator
     *
     * A class for direct saving of actions to the table data store during migration.
     *
     * @since 3.0.0
     */
    class ActionScheduler_DBStoreMigrator extends \ActionScheduler_DBStore
    {
        /**
         * Save an action with optional last attempt date.
         *
         * Normally, saving an action sets its attempted date to 0000-00-00 00:00:00 because when an action is first saved,
         * it can't have been attempted yet, but migrated completed actions will have an attempted date, so we need to save
         * that when first saving the action.
         *
         * @param ActionScheduler_Action $action Action to migrate.
         * @param null|DateTime          $scheduled_date Optional date of the first instance to store.
         * @param null|DateTime          $last_attempt_date Optional date the action was last attempted.
         *
         * @return string The action ID
         * @throws \RuntimeException When the action is not saved.
         */
        public function save_action(\ActionScheduler_Action $action, ?\DateTime $scheduled_date = \null, ?\DateTime $last_attempt_date = \null)
        {
        }
    }
}
namespace Action_Scheduler\Migration {
    /**
     * Class BatchFetcher
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class BatchFetcher
    {
        /**
         * Store instance.
         *
         * @var ActionScheduler_Store
         */
        private $store;
        /**
         * BatchFetcher constructor.
         *
         * @param ActionScheduler_Store $source_store Source store object.
         */
        public function __construct(\ActionScheduler_Store $source_store)
        {
        }
        /**
         * Retrieve a list of actions.
         *
         * @param int $count The number of actions to retrieve.
         *
         * @return int[] A list of action IDs
         */
        public function fetch($count = 10)
        {
        }
        /**
         * Generate a list of prioritized of action search parameters.
         *
         * @param int $count Number of actions to find.
         *
         * @return array
         */
        private function get_query_strategies($count)
        {
        }
    }
    /**
     * Class Config
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * A config builder for the ActionScheduler\Migration\Runner class
     */
    class Config
    {
        /**
         * Source store instance.
         *
         * @var ActionScheduler_Store
         */
        private $source_store;
        /**
         * Source logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $source_logger;
        /**
         * Destination store instance.
         *
         * @var ActionScheduler_Store
         */
        private $destination_store;
        /**
         * Destination logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $destination_logger;
        /**
         * Progress bar object.
         *
         * @var Action_Scheduler\WP_CLI\ProgressBar
         */
        private $progress_bar;
        /**
         * Flag indicating a dryrun.
         *
         * @var bool
         */
        private $dry_run = false;
        /**
         * Config constructor.
         */
        public function __construct()
        {
        }
        /**
         * Get the configured source store.
         *
         * @return ActionScheduler_Store
         * @throws \RuntimeException When source store is not configured.
         */
        public function get_source_store()
        {
        }
        /**
         * Set the configured source store.
         *
         * @param ActionScheduler_Store $store Source store object.
         */
        public function set_source_store(\ActionScheduler_Store $store)
        {
        }
        /**
         * Get the configured source logger.
         *
         * @return ActionScheduler_Logger
         * @throws \RuntimeException When source logger is not configured.
         */
        public function get_source_logger()
        {
        }
        /**
         * Set the configured source logger.
         *
         * @param ActionScheduler_Logger $logger Logger object.
         */
        public function set_source_logger(\ActionScheduler_Logger $logger)
        {
        }
        /**
         * Get the configured destination store.
         *
         * @return ActionScheduler_Store
         * @throws \RuntimeException When destination store is not configured.
         */
        public function get_destination_store()
        {
        }
        /**
         * Set the configured destination store.
         *
         * @param ActionScheduler_Store $store Action store object.
         */
        public function set_destination_store(\ActionScheduler_Store $store)
        {
        }
        /**
         * Get the configured destination logger.
         *
         * @return ActionScheduler_Logger
         * @throws \RuntimeException When destination logger is not configured.
         */
        public function get_destination_logger()
        {
        }
        /**
         * Set the configured destination logger.
         *
         * @param ActionScheduler_Logger $logger Logger object.
         */
        public function set_destination_logger(\ActionScheduler_Logger $logger)
        {
        }
        /**
         * Get flag indicating whether it's a dry run.
         *
         * @return bool
         */
        public function get_dry_run()
        {
        }
        /**
         * Set flag indicating whether it's a dry run.
         *
         * @param bool $dry_run Dry run toggle.
         */
        public function set_dry_run($dry_run)
        {
        }
        /**
         * Get progress bar object.
         *
         * @return ActionScheduler\WPCLI\ProgressBar
         */
        public function get_progress_bar()
        {
        }
        /**
         * Set progress bar object.
         *
         * @param ActionScheduler\WPCLI\ProgressBar $progress_bar Progress bar object.
         */
        public function set_progress_bar(\Action_Scheduler\WP_CLI\ProgressBar $progress_bar)
        {
        }
    }
    /**
     * Class Controller
     *
     * The main plugin/initialization class for migration to custom tables.
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class Controller
    {
        /**
         * Instance.
         *
         * @var self
         */
        private static $instance;
        /**
         * Scheduler instance.
         *
         * @var Action_Scheduler\Migration\Scheduler
         */
        private $migration_scheduler;
        /**
         * Class name of the store object.
         *
         * @var string
         */
        private $store_classname;
        /**
         * Class name of the logger object.
         *
         * @var string
         */
        private $logger_classname;
        /**
         * Flag to indicate migrating custom store.
         *
         * @var bool
         */
        private $migrate_custom_store;
        /**
         * Controller constructor.
         *
         * @param Scheduler $migration_scheduler Migration scheduler object.
         */
        protected function __construct(\Action_Scheduler\Migration\Scheduler $migration_scheduler)
        {
        }
        /**
         * Set the action store class name.
         *
         * @param string $class Classname of the store class.
         *
         * @return string
         */
        public function get_store_class($class)
        {
        }
        /**
         * Set the action logger class name.
         *
         * @param string $class Classname of the logger class.
         *
         * @return string
         */
        public function get_logger_class($class)
        {
        }
        /**
         * Get flag indicating whether a custom datastore is in use.
         *
         * @return bool
         */
        public function has_custom_datastore()
        {
        }
        /**
         * Set up the background migration process.
         *
         * @return void
         */
        public function schedule_migration()
        {
        }
        /**
         * Get the default migration config object
         *
         * @return ActionScheduler\Migration\Config
         */
        public function get_migration_config_object()
        {
        }
        /**
         * Hook dashboard migration notice.
         */
        public function hook_admin_notices()
        {
        }
        /**
         * Show a dashboard notice that migration is in progress.
         */
        public function display_migration_notice()
        {
        }
        /**
         * Add store classes. Hook migration.
         */
        private function hook()
        {
        }
        /**
         * Possibly hook the migration scheduler action.
         */
        public function maybe_hook_migration()
        {
        }
        /**
         * Allow datastores to enable migration to AS tables.
         */
        public function allow_migration()
        {
        }
        /**
         * Proceed with the migration if the dependencies have been met.
         */
        public static function init()
        {
        }
        /**
         * Singleton factory.
         */
        public static function instance()
        {
        }
    }
    /**
     * Class DryRun_ActionMigrator
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class DryRun_ActionMigrator extends \Action_Scheduler\Migration\ActionMigrator
    {
        /**
         * Simulate migrating an action.
         *
         * @param int $source_action_id Action ID.
         *
         * @return int
         */
        public function migrate($source_action_id)
        {
        }
    }
    /**
     * Class LogMigrator
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class LogMigrator
    {
        /**
         * Source logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $source;
        /**
         * Destination logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $destination;
        /**
         * ActionMigrator constructor.
         *
         * @param ActionScheduler_Logger $source_logger Source logger object.
         * @param ActionScheduler_Logger $destination_logger Destination logger object.
         */
        public function __construct(\ActionScheduler_Logger $source_logger, \ActionScheduler_Logger $destination_logger)
        {
        }
        /**
         * Migrate an action log.
         *
         * @param int $source_action_id Source logger object.
         * @param int $destination_action_id Destination logger object.
         */
        public function migrate($source_action_id, $destination_action_id)
        {
        }
    }
    /**
     * Class DryRun_LogMigrator
     *
     * @package Action_Scheduler\Migration
     *
     * @codeCoverageIgnore
     */
    class DryRun_LogMigrator extends \Action_Scheduler\Migration\LogMigrator
    {
        /**
         * Simulate migrating an action log.
         *
         * @param int $source_action_id Source logger object.
         * @param int $destination_action_id Destination logger object.
         */
        public function migrate($source_action_id, $destination_action_id)
        {
        }
    }
    /**
     * Class Runner
     *
     * @package Action_Scheduler\Migration
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class Runner
    {
        /**
         * Source store instance.
         *
         * @var ActionScheduler_Store
         */
        private $source_store;
        /**
         * Destination store instance.
         *
         * @var ActionScheduler_Store
         */
        private $destination_store;
        /**
         * Source logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $source_logger;
        /**
         * Destination logger instance.
         *
         * @var ActionScheduler_Logger
         */
        private $destination_logger;
        /**
         * Batch fetcher instance.
         *
         * @var BatchFetcher
         */
        private $batch_fetcher;
        /**
         * Action migrator instance.
         *
         * @var ActionMigrator
         */
        private $action_migrator;
        /**
         * Log migrator instance.
         *
         * @var LogMigrator
         */
        private $log_migrator;
        /**
         * Progress bar instance.
         *
         * @var ProgressBar
         */
        private $progress_bar;
        /**
         * Runner constructor.
         *
         * @param Config $config Migration configuration object.
         */
        public function __construct(\Action_Scheduler\Migration\Config $config)
        {
        }
        /**
         * Run migration batch.
         *
         * @param int $batch_size Optional batch size. Default 10.
         *
         * @return int Size of batch processed.
         */
        public function run($batch_size = 10)
        {
        }
        /**
         * Migration a batch of actions.
         *
         * @param array $action_ids List of action IDs to migrate.
         */
        public function migrate_actions(array $action_ids)
        {
        }
        /**
         * Initialize destination store and logger.
         */
        public function init_destination()
        {
        }
    }
    /**
     * Class Scheduler
     *
     * @package Action_Scheduler\WP_CLI
     *
     * @since 3.0.0
     *
     * @codeCoverageIgnore
     */
    class Scheduler
    {
        /** Migration action hook. */
        const HOOK = 'action_scheduler/migration_hook';
        /** Migration action group. */
        const GROUP = 'action-scheduler-migration';
        /**
         * Set up the callback for the scheduled job.
         */
        public function hook()
        {
        }
        /**
         * Remove the callback for the scheduled job.
         */
        public function unhook()
        {
        }
        /**
         * The migration callback.
         */
        public function run_migration()
        {
        }
        /**
         * Mark the migration complete.
         */
        public function mark_complete()
        {
        }
        /**
         * Get a flag indicating whether the migration is scheduled.
         *
         * @return bool Whether there is a pending action in the store to handle the migration
         */
        public function is_migration_scheduled()
        {
        }
        /**
         * Schedule the migration.
         *
         * @param int $when Optional timestamp to run the next migration batch. Defaults to now.
         *
         * @return string The action ID
         */
        public function schedule_migration($when = 0)
        {
        }
        /**
         * Remove the scheduled migration action.
         */
        public function unschedule_migration()
        {
        }
        /**
         * Get migration batch schedule interval.
         *
         * @return int Seconds between migration runs. Defaults to 0 seconds to allow chaining migration via Async Runners.
         */
        private function get_schedule_interval()
        {
        }
        /**
         * Get migration batch size.
         *
         * @return int Number of actions to migrate in each batch. Defaults to 250.
         */
        private function get_batch_size()
        {
        }
        /**
         * Get migration runner object.
         *
         * @return Runner
         */
        private function get_migration_runner()
        {
        }
    }
}
namespace {
    /**
     * Class ActionScheduler_SimpleSchedule
     */
    class ActionScheduler_SimpleSchedule extends \ActionScheduler_Abstract_Schedule
    {
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null|DateTime
         */
        private $timestamp = \null;
        /**
         * Calculate when this schedule should start after a given date & time using
         * the number of seconds between recurrences.
         *
         * @param DateTime $after Timestamp.
         *
         * @return DateTime|null
         */
        public function calculate_next(\DateTime $after)
        {
        }
        /**
         * Schedule is not recurring.
         *
         * @return bool
         */
        public function is_recurring()
        {
        }
        /**
         * Serialize schedule with data required prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, schedules used different property names to refer
         * to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. Action Scheduler 3.0.0
         * aligned properties and property names for better inheritance. To guard against the
         * scheduled date for single actions always being seen as "now" if downgrading to
         * Action Scheduler < 3.0.0, we need to also store the data with the old property names
         * so if it's unserialized in AS < 3.0, the schedule doesn't end up with a null recurrence.
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Unserialize recurring schedules serialized/stored prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, schedules used different property names to refer
         * to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. Action Scheduler 3.0.0
         * aligned properties and property names for better inheritance. To maintain backward
         * compatibility with schedules serialized and stored prior to 3.0, we need to correctly
         * map the old property names with matching visibility.
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_SimpleSchedule
     */
    class ActionScheduler_CanceledSchedule extends \ActionScheduler_SimpleSchedule
    {
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null
         */
        private $timestamp = \null;
        /**
         * Calculate when the next instance of this schedule would run based on a given date & time.
         *
         * @param DateTime $after Timestamp.
         *
         * @return DateTime|null
         */
        public function calculate_next(\DateTime $after)
        {
        }
        /**
         * Cancelled actions should never have a next schedule, even if get_next()
         * is called with $after < $this->scheduled_date.
         *
         * @param DateTime $after Timestamp.
         * @return DateTime|null
         */
        public function get_next(\DateTime $after)
        {
        }
        /**
         * Action is not recurring.
         *
         * @return bool
         */
        public function is_recurring()
        {
        }
        /**
         * Unserialize recurring schedules serialized/stored prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, schedules used different property names to refer
         * to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. Action Scheduler 3.0.0
         * aligned properties and property names for better inheritance. To maintain backward
         * compatibility with schedules serialized and stored prior to 3.0, we need to correctly
         * map the old property names with matching visibility.
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_CronSchedule
     */
    class ActionScheduler_CronSchedule extends \ActionScheduler_Abstract_RecurringSchedule implements \ActionScheduler_Schedule
    {
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null
         */
        private $start_timestamp = \null;
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null
         */
        private $cron = \null;
        /**
         * Wrapper for parent constructor to accept a cron expression string and map it to a CronExpression for this
         * objects $recurrence property.
         *
         * @param DateTime              $start The date & time to run the action at or after. If $start aligns with the CronSchedule passed via $recurrence, it will be used. If it does not align, the first matching date after it will be used.
         * @param CronExpression|string $recurrence The CronExpression used to calculate the schedule's next instance.
         * @param DateTime|null         $first (Optional) The date & time the first instance of this interval schedule ran. Default null, meaning this is the first instance.
         */
        public function __construct(\DateTime $start, $recurrence, ?\DateTime $first = \null)
        {
        }
        /**
         * Calculate when an instance of this schedule would start based on a given
         * date & time using its the CronExpression.
         *
         * @param DateTime $after Timestamp.
         * @return DateTime
         */
        protected function calculate_next(\DateTime $after)
        {
        }
        /**
         * Get the schedule's recurrence.
         *
         * @return string
         */
        public function get_recurrence()
        {
        }
        /**
         * Serialize cron schedules with data required prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, recurring schedules used different property names to
         * refer to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. Action Scheduler 3.0.0
         * aligned properties and property names for better inheritance. To guard against the
         * possibility of infinite loops if downgrading to Action Scheduler < 3.0.0, we need to
         * also store the data with the old property names so if it's unserialized in AS < 3.0,
         * the schedule doesn't end up with a null recurrence.
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Unserialize cron schedules serialized/stored prior to AS 3.0.0
         *
         * For more background, @see ActionScheduler_Abstract_RecurringSchedule::__wakeup().
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_IntervalSchedule
     */
    class ActionScheduler_IntervalSchedule extends \ActionScheduler_Abstract_RecurringSchedule implements \ActionScheduler_Schedule
    {
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null
         */
        private $start_timestamp = \null;
        /**
         * Deprecated property @see $this->__wakeup() for details.
         *
         * @var null
         */
        private $interval_in_seconds = \null;
        /**
         * Calculate when this schedule should start after a given date & time using
         * the number of seconds between recurrences.
         *
         * @param DateTime $after Timestamp.
         * @return DateTime
         */
        protected function calculate_next(\DateTime $after)
        {
        }
        /**
         * Schedule interval in seconds.
         *
         * @return int
         */
        public function interval_in_seconds()
        {
        }
        /**
         * Serialize interval schedules with data required prior to AS 3.0.0
         *
         * Prior to Action Scheduler 3.0.0, recurring schedules used different property names to
         * refer to equivalent data. For example, ActionScheduler_IntervalSchedule::start_timestamp
         * was the same as ActionScheduler_SimpleSchedule::timestamp. Action Scheduler 3.0.0
         * aligned properties and property names for better inheritance. To guard against the
         * possibility of infinite loops if downgrading to Action Scheduler < 3.0.0, we need to
         * also store the data with the old property names so if it's unserialized in AS < 3.0,
         * the schedule doesn't end up with a null/false/0 recurrence.
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Unserialize interval schedules serialized/stored prior to AS 3.0.0
         *
         * For more background, @see ActionScheduler_Abstract_RecurringSchedule::__wakeup().
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_NullSchedule
     */
    class ActionScheduler_NullSchedule extends \ActionScheduler_SimpleSchedule
    {
        /**
         * DateTime instance.
         *
         * @var DateTime|null
         */
        protected $scheduled_date;
        /**
         * Make the $date param optional and default to null.
         *
         * @param null|DateTime $date The date & time to run the action.
         */
        public function __construct(?\DateTime $date = \null)
        {
        }
        /**
         * This schedule has no scheduled DateTime, so we need to override the parent __sleep().
         *
         * @return array
         */
        public function __sleep()
        {
        }
        /**
         * Wakeup.
         */
        public function __wakeup()
        {
        }
    }
    /**
     * Class ActionScheduler_LoggerSchema
     *
     * @codeCoverageIgnore
     *
     * Creates a custom table for storing action logs
     */
    class ActionScheduler_LoggerSchema extends \ActionScheduler_Abstract_Schema
    {
        const LOG_TABLE = 'actionscheduler_logs';
        /**
         * Schema version.
         *
         * Increment this value to trigger a schema update.
         *
         * @var int
         */
        protected $schema_version = 3;
        /**
         * Construct.
         */
        public function __construct()
        {
        }
        /**
         * Performs additional setup work required to support this schema.
         */
        public function init()
        {
        }
        /**
         * Get table definition.
         *
         * @param string $table Table name.
         */
        protected function get_table_definition($table)
        {
        }
        /**
         * Update the logs table schema, allowing datetime fields to be NULL.
         *
         * This is needed because the NOT NULL constraint causes a conflict with some versions of MySQL
         * configured with sql_mode=NO_ZERO_DATE, which can for instance lead to tables not being created.
         *
         * Most other schema updates happen via ActionScheduler_Abstract_Schema::update_table(), however
         * that method relies on dbDelta() and this change is not possible when using that function.
         *
         * @param string $table Name of table being updated.
         * @param string $db_version The existing schema version of the table.
         */
        public function update_schema_3_0($table, $db_version)
        {
        }
    }
    /**
     * Class ActionScheduler_StoreSchema
     *
     * @codeCoverageIgnore
     *
     * Creates custom tables for storing scheduled actions
     */
    class ActionScheduler_StoreSchema extends \ActionScheduler_Abstract_Schema
    {
        const ACTIONS_TABLE = 'actionscheduler_actions';
        const CLAIMS_TABLE = 'actionscheduler_claims';
        const GROUPS_TABLE = 'actionscheduler_groups';
        const DEFAULT_DATE = '0000-00-00 00:00:00';
        /**
         * Schema version.
         *
         * Increment this value to trigger a schema update.
         *
         * @var int
         */
        protected $schema_version = 9;
        /**
         * Construct.
         */
        public function __construct()
        {
        }
        /**
         * Performs additional setup work required to support this schema.
         */
        public function init()
        {
        }
        /**
         * Get table definition.
         *
         * @param string $table Table name.
         */
        protected function get_table_definition($table)
        {
        }
        /**
         * Update the actions table schema, allowing datetime fields to be NULL.
         *
         * This is needed because the NOT NULL constraint causes a conflict with some versions of MySQL
         * configured with sql_mode=NO_ZERO_DATE, which can for instance lead to tables not being created.
         *
         * Most other schema updates happen via ActionScheduler_Abstract_Schema::update_table(), however
         * that method relies on dbDelta() and this change is not possible when using that function.
         *
         * @param string $table Name of table being updated.
         * @param string $db_version The existing schema version of the table.
         */
        public function update_schema_5_0($table, $db_version)
        {
        }
    }
    /**
     * CRON expression parser that can determine whether or not a CRON expression is
     * due to run, the next run date and previous run date of a CRON expression.
     * The determinations made by this class are accurate if checked run once per
     * minute (seconds are dropped from date time comparisons).
     *
     * Schedule parts must map to:
     * minute [0-59], hour [0-23], day of month, month [1-12|JAN-DEC], day of week
     * [1-7|MON-SUN], and an optional year.
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     * @link http://en.wikipedia.org/wiki/Cron
     */
    class CronExpression
    {
        const MINUTE = 0;
        const HOUR = 1;
        const DAY = 2;
        const MONTH = 3;
        const WEEKDAY = 4;
        const YEAR = 5;
        /**
         * @var array CRON expression parts
         */
        private $cronParts;
        /**
         * @var CronExpression_FieldFactory CRON field factory
         */
        private $fieldFactory;
        /**
         * @var array Order in which to test of cron parts
         */
        private static $order = array(self::YEAR, self::MONTH, self::DAY, self::WEEKDAY, self::HOUR, self::MINUTE);
        /**
        * Factory method to create a new CronExpression.
        *
        * @param string $expression The CRON expression to create.  There are
        *      several special predefined values which can be used to substitute the
        *      CRON expression:
        *
        *      @yearly, @annually) - Run once a year, midnight, Jan. 1 - 0 0 1 1 *
        *      @monthly - Run once a month, midnight, first of month - 0 0 1 * *
        *      @weekly - Run once a week, midnight on Sun - 0 0 * * 0
        *      @daily - Run once a day, midnight - 0 0 * * *
        *      @hourly - Run once an hour, first minute - 0 * * * *
        *
        *@param CronExpression_FieldFactory $fieldFactory (optional) Field factory to use
        *
        * @return CronExpression
        */
        public static function factory($expression, ?\CronExpression_FieldFactory $fieldFactory = \null)
        {
        }
        /**
         * Parse a CRON expression
         *
         * @param string       $expression   CRON expression (e.g. '8 * * * *')
         * @param CronExpression_FieldFactory $fieldFactory Factory to create cron fields
         */
        public function __construct($expression, \CronExpression_FieldFactory $fieldFactory)
        {
        }
        /**
         * Set or change the CRON expression
         *
         * @param string $value CRON expression (e.g. 8 * * * *)
         *
         * @return CronExpression
         * @throws InvalidArgumentException if not a valid CRON expression
         */
        public function setExpression($value)
        {
        }
        /**
         * Set part of the CRON expression
         *
         * @param int    $position The position of the CRON expression to set
         * @param string $value    The value to set
         *
         * @return CronExpression
         * @throws InvalidArgumentException if the value is not valid for the part
         */
        public function setPart($position, $value)
        {
        }
        /**
         * Get a next run date relative to the current date or a specific date
         *
         * @param string|DateTime $currentTime (optional) Relative calculation date
         * @param int             $nth         (optional) Number of matches to skip before returning a
         *     matching next run date.  0, the default, will return the current
         *     date and time if the next run date falls on the current date and
         *     time.  Setting this value to 1 will skip the first match and go to
         *     the second match.  Setting this value to 2 will skip the first 2
         *     matches and so on.
         * @param bool $allowCurrentDate (optional) Set to TRUE to return the
         *     current date if it matches the cron expression
         *
         * @return DateTime
         * @throws RuntimeException on too many iterations
         */
        public function getNextRunDate($currentTime = 'now', $nth = 0, $allowCurrentDate = \false)
        {
        }
        /**
         * Get a previous run date relative to the current date or a specific date
         *
         * @param string|DateTime $currentTime      (optional) Relative calculation date
         * @param int             $nth              (optional) Number of matches to skip before returning
         * @param bool            $allowCurrentDate (optional) Set to TRUE to return the
         *     current date if it matches the cron expression
         *
         * @return DateTime
         * @throws RuntimeException on too many iterations
         * @see CronExpression::getNextRunDate
         */
        public function getPreviousRunDate($currentTime = 'now', $nth = 0, $allowCurrentDate = \false)
        {
        }
        /**
         * Get multiple run dates starting at the current date or a specific date
         *
         * @param int             $total            Set the total number of dates to calculate
         * @param string|DateTime $currentTime      (optional) Relative calculation date
         * @param bool            $invert           (optional) Set to TRUE to retrieve previous dates
         * @param bool            $allowCurrentDate (optional) Set to TRUE to return the
         *     current date if it matches the cron expression
         *
         * @return array Returns an array of run dates
         */
        public function getMultipleRunDates($total, $currentTime = 'now', $invert = \false, $allowCurrentDate = \false)
        {
        }
        /**
         * Get all or part of the CRON expression
         *
         * @param string $part (optional) Specify the part to retrieve or NULL to
         *      get the full cron schedule string.
         *
         * @return string|null Returns the CRON expression, a part of the
         *      CRON expression, or NULL if the part was specified but not found
         */
        public function getExpression($part = \null)
        {
        }
        /**
         * Helper method to output the full expression.
         *
         * @return string Full CRON expression
         */
        public function __toString()
        {
        }
        /**
         * Determine if the cron is due to run based on the current date or a
         * specific date.  This method assumes that the current number of
         * seconds are irrelevant, and should be called once per minute.
         *
         * @param string|DateTime $currentTime (optional) Relative calculation date
         *
         * @return bool Returns TRUE if the cron is due to run or FALSE if not
         */
        public function isDue($currentTime = 'now')
        {
        }
        /**
         * Get the next or previous run date of the expression relative to a date
         *
         * @param string|DateTime $currentTime      (optional) Relative calculation date
         * @param int             $nth              (optional) Number of matches to skip before returning
         * @param bool            $invert           (optional) Set to TRUE to go backwards in time
         * @param bool            $allowCurrentDate (optional) Set to TRUE to return the
         *     current date if it matches the cron expression
         *
         * @return DateTime
         * @throws RuntimeException on too many iterations
         */
        protected function getRunDate($currentTime = \null, $nth = 0, $invert = \false, $allowCurrentDate = \false)
        {
        }
    }
    /**
     * CRON field interface
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    interface CronExpression_FieldInterface
    {
        /**
         * Check if the respective value of a DateTime field satisfies a CRON exp
         *
         * @param DateTime $date  DateTime object to check
         * @param string   $value CRON expression to test against
         *
         * @return bool Returns TRUE if satisfied, FALSE otherwise
         */
        public function isSatisfiedBy(\DateTime $date, $value);
        /**
         * When a CRON expression is not satisfied, this method is used to increment
         * or decrement a DateTime object by the unit of the cron field
         *
         * @param DateTime $date   DateTime object to change
         * @param bool     $invert (optional) Set to TRUE to decrement
         *
         * @return CronExpression_FieldInterface
         */
        public function increment(\DateTime $date, $invert = \false);
        /**
         * Validates a CRON expression for a given field
         *
         * @param string $value CRON expression value to validate
         *
         * @return bool Returns TRUE if valid, FALSE otherwise
         */
        public function validate($value);
    }
    /**
     * Abstract CRON expression field
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    abstract class CronExpression_AbstractField implements \CronExpression_FieldInterface
    {
        /**
         * Check to see if a field is satisfied by a value
         *
         * @param string $dateValue Date value to check
         * @param string $value     Value to test
         *
         * @return bool
         */
        public function isSatisfied($dateValue, $value)
        {
        }
        /**
         * Check if a value is a range
         *
         * @param string $value Value to test
         *
         * @return bool
         */
        public function isRange($value)
        {
        }
        /**
         * Check if a value is an increments of ranges
         *
         * @param string $value Value to test
         *
         * @return bool
         */
        public function isIncrementsOfRanges($value)
        {
        }
        /**
         * Test if a value is within a range
         *
         * @param string $dateValue Set date value
         * @param string $value     Value to test
         *
         * @return bool
         */
        public function isInRange($dateValue, $value)
        {
        }
        /**
         * Test if a value is within an increments of ranges (offset[-to]/step size)
         *
         * @param string $dateValue Set date value
         * @param string $value     Value to test
         *
         * @return bool
         */
        public function isInIncrementsOfRanges($dateValue, $value)
        {
        }
    }
    /**
     * Day of month field.  Allows: * , / - ? L W
     *
     * 'L' stands for "last" and specifies the last day of the month.
     *
     * The 'W' character is used to specify the weekday (Monday-Friday) nearest the
     * given day. As an example, if you were to specify "15W" as the value for the
     * day-of-month field, the meaning is: "the nearest weekday to the 15th of the
     * month". So if the 15th is a Saturday, the trigger will fire on Friday the
     * 14th. If the 15th is a Sunday, the trigger will fire on Monday the 16th. If
     * the 15th is a Tuesday, then it will fire on Tuesday the 15th. However if you
     * specify "1W" as the value for day-of-month, and the 1st is a Saturday, the
     * trigger will fire on Monday the 3rd, as it will not 'jump' over the boundary
     * of a month's days. The 'W' character can only be specified when the
     * day-of-month is a single day, not a range or list of days.
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_DayOfMonthField extends \CronExpression_AbstractField
    {
        /**
         * Get the nearest day of the week for a given day in a month
         *
         * @param int $currentYear  Current year
         * @param int $currentMonth Current month
         * @param int $targetDay    Target day of the month
         *
         * @return DateTime Returns the nearest date
         */
        private static function getNearestWeekday($currentYear, $currentMonth, $targetDay)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
    /**
     * Day of week field.  Allows: * / , - ? L #
     *
     * Days of the week can be represented as a number 0-7 (0|7 = Sunday)
     * or as a three letter string: SUN, MON, TUE, WED, THU, FRI, SAT.
     *
     * 'L' stands for "last". It allows you to specify constructs such as
     * "the last Friday" of a given month.
     *
     * '#' is allowed for the day-of-week field, and must be followed by a
     * number between one and five. It allows you to specify constructs such as
     * "the second Friday" of a given month.
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_DayOfWeekField extends \CronExpression_AbstractField
    {
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
    /**
     * CRON field factory implementing a flyweight factory
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     * @link http://en.wikipedia.org/wiki/Cron
     */
    class CronExpression_FieldFactory
    {
        /**
         * @var array Cache of instantiated fields
         */
        private $fields = array();
        /**
         * Get an instance of a field object for a cron expression position
         *
         * @param int $position CRON expression position value to retrieve
         *
         * @return CronExpression_FieldInterface
         * @throws InvalidArgumentException if a position is not valid
         */
        public function getField($position)
        {
        }
    }
    /**
     * Hours field.  Allows: * , / -
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_HoursField extends \CronExpression_AbstractField
    {
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
    /**
     * Minutes field.  Allows: * , / -
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_MinutesField extends \CronExpression_AbstractField
    {
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
    /**
     * Month field.  Allows: * , / -
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_MonthField extends \CronExpression_AbstractField
    {
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
    /**
     * Year field.  Allows: * , / -
     *
     * @author Michael Dowling <mtdowling@gmail.com>
     */
    class CronExpression_YearField extends \CronExpression_AbstractField
    {
        /**
         * {@inheritdoc}
         */
        public function isSatisfiedBy(\DateTime $date, $value)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function increment(\DateTime $date, $invert = \false)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function validate($value)
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint {
    /**
     * Built-in exporters.
     */
    class BuiltInExporters
    {
        /**
         * Get all built-in exporters.
         *
         * @return array List of all built-in exporters.
         */
        public function get_all()
        {
        }
    }
    /**
     * Class BuiltInStepProcessors
     *
     * @package Automattic\WooCommerce\Blueprint
     */
    class BuiltInStepProcessors
    {
        /**
         * BuiltInStepProcessors constructor.
         */
        public function __construct()
        {
        }
        /**
         * Returns an array of all step processors.
         *
         * @return array The array of step processors.
         */
        public function get_all()
        {
        }
        /**
         * Creates the processor for installing plugins.
         *
         * @return ImportInstallPlugin The processor for installing plugins.
         */
        private function create_install_plugins_processor()
        {
        }
        /**
         * Creates the processor for installing themes.
         *
         * @return ImportInstallTheme The processor for installing themes.
         */
        private function create_install_themes_processor()
        {
        }
    }
    /**
     * Class ClassExtractor
     *
     * Provides functionality to manipulate PHP class files by replacing variables,
     * adding prefixes, and removing strict types declarations.
     *
     * This class is used to generate 'code' part for runPHP step from a template file.
     */
    class ClassExtractor
    {
        /**
         * Path to the PHP file being processed.
         *
         * @var string
         */
        private string $file_path;
        /**
         * Whether the file contains a strict types declaration.
         *
         * @var bool
         */
        private bool $has_strict_types_declaration = false;
        /**
         * PHP code to prefix to the final output.
         *
         * @var string
         */
        private string $prefix = '';
        /**
         * Replacements for class variables.
         *
         * @var array
         */
        private array $class_variable_replacements = array();
        /**
         * Replacements for method variables.
         *
         * @var array
         */
        private array $method_variable_replacements = array();
        /**
         * Constructor.
         *
         * @param string $file_path Path to the PHP file to process.
         *
         * @throws \InvalidArgumentException If the file does not exist.
         */
        public function __construct(string $file_path)
        {
        }
        /**
         * Adds a prefix to include the WordPress wp-load.php file.
         *
         * @return $this
         */
        public function with_wp_load()
        {
        }
        /**
         * Replaces a class variable with a new value.
         *
         * @param string $variable_name Name of the class variable.
         * @param mixed  $new_value The new value to assign to the variable.
         *
         * @return $this
         */
        public function replace_class_variable($variable_name, $new_value)
        {
        }
        /**
         * Replaces a variable inside a method with a new value.
         *
         * @param string $method_name Name of the method.
         * @param string $variable_name Name of the variable to replace.
         * @param mixed  $new_value The new value to assign to the variable.
         *
         * @return $this
         */
        public function replace_method_variable($method_name, $variable_name, $new_value)
        {
        }
        /**
         * Generates the processed PHP code with applied replacements and prefixes.
         *
         * @return string The modified PHP code.
         */
        public function get_code()
        {
        }
        /**
         * Applies a replacement to a class variable in the file content.
         *
         * @param string $file_content The content of the PHP file.
         * @param string $variable_name The name of the variable to replace.
         * @param mixed  $new_value The new value for the variable.
         *
         * @return string The updated file content.
         */
        private function apply_class_variable_replacement($file_content, $variable_name, $new_value)
        {
        }
        /**
         * Applies a replacement to a variable in a specific method.
         *
         * @param string $file_content The content of the PHP file.
         * @param string $method_name The name of the method containing the variable.
         * @param string $variable_name The name of the variable to replace.
         * @param mixed  $new_value The new value for the variable.
         *
         * @return string The updated file content.
         */
        private function apply_variable_replacement($file_content, $method_name, $variable_name, $new_value)
        {
        }
        /**
         * Checks if the file has a strict types declaration.
         *
         * @return bool True if the file has a strict types declaration, false otherwise.
         */
        public function has_strict_type_declaration()
        {
        }
    }
    /**
     * Class Cli.
     *
     * This class is included and execute from WC_CLI(class-wc-cli.php) to register
     * WP CLI commands.
     */
    class Cli
    {
        /**
         * Register WP CLI commands.
         *
         * @return void
         */
        public static function register_commands()
        {
        }
    }
    /**
     * Trait UseWPFunctions
     */
    trait UseWPFunctions
    {
        /**
         * Whether the filesystem has been initialized.
         *
         * @var bool
         */
        private $filesystem_initialized = false;
        /**
         * Adds a filter to a specified tag.
         *
         * @param string   $tag             The name of the filter to hook the $function_to_add to.
         * @param callable $function_to_add The callback to be run when the filter is applied.
         * @param int      $priority        Optional. Used to specify the order in which the functions
         *                                  associated with a particular action are executed. Default 10.
         * @param int      $accepted_args   Optional. The number of arguments the function accepts. Default 1.
         */
        public function wp_add_filter($tag, $function_to_add, $priority = 10, $accepted_args = 1)
        {
        }
        /**
         * Adds an action to a specified tag.
         *
         * @param string   $tag             The name of the action to hook the $function_to_add to.
         * @param callable $function_to_add The callback to be run when the action is triggered.
         * @param int      $priority        Optional. Used to specify the order in which the functions
         *                                  associated with a particular action are executed. Default 10.
         * @param int      $accepted_args   Optional. The number of arguments the function accepts. Default 1.
         */
        public function wp_add_action($tag, $function_to_add, $priority = 10, $accepted_args = 1)
        {
        }
        /**
         * Calls the functions added to a filter hook.
         *
         * @param string $tag   The name of the filter hook.
         * @param mixed  $value The value on which the filters hooked to $tag are applied on.
         * @return mixed The filtered value after all hooked functions are applied to it.
         */
        // phpcs:ignore
        public function wp_apply_filters($tag, $value)
        {
        }
        /**
         * Executes the functions hooked on a specific action hook.
         *
         * @param string $tag The name of the action to be executed.
         * @param mixed  ...$args Optional. Additional arguments which are passed on to the functions hooked to the action.
         */
        public function wp_do_action($tag, ...$args)
        {
        }
        /**
         * Checks if a plugin is active.
         *
         * @param string $plugin Path to the plugin file relative to the plugins directory.
         * @return bool True if the plugin is active, false otherwise.
         */
        public function wp_is_plugin_active(string $plugin)
        {
        }
        /**
         * Retrieves plugin information from the WordPress Plugin API.
         *
         * @param string $action The type of information to retrieve from the API.
         * @param array  $args Optional. Arguments to pass to the API.
         * @return object|WP_Error The API response object or WP_Error on failure.
         */
        public function wp_plugins_api($action, $args = array())
        {
        }
        /**
         * Retrieves all plugins.
         *
         * @param string $plugin_folder Optional. Path to the plugin folder to scan.
         * @return array Array of plugins.
         */
        public function wp_get_plugins(string $plugin_folder = '')
        {
        }
        /**
         * Retrieves all themes.
         *
         * @param array $args Optional. Arguments to pass to the API.
         * @return array Array of themes.
         */
        public function wp_get_themes($args = array())
        {
        }
        /**
         * Retrieves a theme.
         *
         * @param string|null $stylesheet Optional. The theme's stylesheet name.
         * @return WP_Theme The theme object.
         */
        public function wp_get_theme($stylesheet = null)
        {
        }
        /**
         * Retrieves theme information from the WordPress Theme API.
         *
         * @param string $action The type of information to retrieve from the API.
         * @param array  $args Optional. Arguments to pass to the API.
         * @return object|WP_Error The API response object or WP_Error on failure.
         */
        public function wp_themes_api($action, $args = array())
        {
        }
        /**
         * Activates a plugin.
         *
         * @param string $plugin Path to the plugin file relative to the plugins directory.
         * @param string $redirect Optional. URL to redirect to after activation.
         * @param bool   $network_wide Optional. Whether to enable the plugin for all sites in the network.
         * @param bool   $silent Optional. Whether to prevent calling activation hooks.
         * @return WP_Error|null WP_Error on failure, null on success.
         */
        public function wp_activate_plugin($plugin, $redirect = '', $network_wide = false, $silent = false)
        {
        }
        /**
         * Deletes plugins.
         *
         * @param array $plugins List of plugins to delete.
         * @return array|WP_Error|null Array of results or WP_Error on failure, null if filesystem credentials are required to proceed.
         */
        public function wp_delete_plugins($plugins)
        {
        }
        /**
         * Updates an option in the database.
         *
         * @param string      $option Name of the option to update.
         * @param mixed       $value New value for the option.
         * @param string|null $autoload Optional. Whether to load the option when WordPress starts up.
         * @return bool True if option was updated, false otherwise.
         */
        public function wp_update_option($option, $value, $autoload = null)
        {
        }
        /**
         * Retrieves an option from the database.
         *
         * @param string $option Name of the option to retrieve.
         * @param mixed  $default_value Optional. Default value to return if the option does not exist.
         * @return mixed Value of the option or $default if the option does not exist.
         */
        public function wp_get_option($option, $default_value = false)
        {
        }
        /**
         * Switches the current theme.
         *
         * @param string $name The name of the theme to switch to.
         */
        public function wp_switch_theme($name)
        {
        }
        /**
         * Initializes the WordPress filesystem.
         *
         * @return bool
         */
        public function wp_init_filesystem()
        {
        }
        /**
         * Unzips a file to a specified location.
         *
         * @param string $path Path to the ZIP file.
         * @param string $to Destination directory.
         * @return bool|WP_Error True on success, WP_Error on failure.
         */
        public function wp_unzip_file($path, $to)
        {
        }
        /**
         * Retrieves the upload directory information.
         *
         * @return array Array of upload directory information.
         */
        public function wp_upload_dir()
        {
        }
        /**
         * Retrieves the root directory of the current theme.
         *
         * @return string The root directory of the current theme.
         */
        public function wp_get_theme_root()
        {
        }
        /**
         * Checks if a variable is a WP_Error.
         *
         * @param mixed $thing Variable to check.
         * @return bool True if the variable is a WP_Error, false otherwise.
         */
        public function is_wp_error($thing)
        {
        }
        /**
         * Downloads a file from a URL.
         *
         * @param string $url The URL of the file to download.
         * @return string|WP_Error The local file path on success, WP_Error on failure.
         */
        public function wp_download_url($url)
        {
        }
        /**
         * Alias for WP_Filesystem::put_contents().
         *
         * @param string $file_path The path to the file to write.
         * @param mixed  $content    The data to write to the file.
         *
         * @return bool True on success, false on failure.
         */
        public function wp_filesystem_put_contents($file_path, $content)
        {
        }
        /**
         * Alias for WP_Filesystem::get_contents().
         *
         * @param string $file_path The path to the file to read.
         * @return string|false The contents of the file, or false on failure.
         */
        public function wp_filesystem_get_contents($file_path)
        {
        }
        /**
         * Retrieves the current user's ID.
         *
         * @return int The current user's ID.
         */
        public function wp_get_current_user_id()
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\Cli {
    /**
     * Class ExportCli
     *
     * This class handles the CLI commands for exporting schemas.
     *
     * @package Automattic\WooCommerce\Blueprint\Cli
     */
    class ExportCli
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * The path where the exported schema will be saved.
         *
         * @var string The path where the exported schema will be saved.
         */
        private string $save_to;
        /**
         * ExportCli constructor.
         *
         * @param string $save_to The path where the exported schema will be saved.
         */
        public function __construct($save_to)
        {
        }
        /**
         * Run the export process.
         *
         * @param array $args The arguments for the export process.
         */
        public function run($args = array())
        {
        }
    }
    /**
     * Class ImportCli
     */
    class ImportCli
    {
        /**
         * Schema path
         *
         * @var string $schema_path The path to the schema file.
         */
        private $schema_path;
        /**
         * ImportCli constructor.
         *
         * @param string $schema_path The path to the schema file.
         */
        public function __construct($schema_path)
        {
        }
        /**
         * Run the import process.
         *
         * @param array $optional_args Optional arguments.
         *
         * @return void
         */
        public function run($optional_args)
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint {
    trait UsePubSub
    {
        /**
         * Subscribers.
         *
         * @var array
         */
        private array $subscribers = array();
        /**
         * Subscribe to an event with a callback.
         *
         * @param string   $event The event name.
         * @param callable $callback The callback to execute when the event is published.
         * @return void
         */
        public function subscribe(string $event, callable $callback): void
        {
        }
        /**
         * Publish an event to all subscribers.
         *
         * @param string $event The event name.
         * @param mixed  ...$args Arguments to pass to the callbacks.
         * @return void
         */
        public function publish(string $event, ...$args): void
        {
        }
        /**
         * Unsubscribe a specific callback from an event.
         *
         * @param string   $event The event name.
         * @param callable $callback The callback to remove.
         * @return void
         */
        public function unsubscribe(string $event, callable $callback): void
        {
        }
    }
    /**
     * Class ExportSchema
     *
     * Handles the export schema functionality for WooCommerce.
     *
     * @package Automattic\WooCommerce\Blueprint
     */
    class ExportSchema
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        use \Automattic\WooCommerce\Blueprint\UsePubSub;
        /**
         * Step exporters.
         *
         * @var StepExporter[] Array of step exporters.
         */
        protected array $exporters = array();
        /**
         * ExportSchema constructor.
         *
         * @param StepExporter[] $exporters Array of step exporters.
         */
        public function __construct($exporters = array())
        {
        }
        /**
         * Export the schema steps.
         *
         * @param string[] $steps Array of step names to export, optional.
         *
         * @return array|WP_Error The exported schema array or a WP_Error if the export fails.
         */
        public function export($steps = array())
        {
        }
        /**
         * Subscribe to the onBeforeExport event.
         *
         * @param string   $step_name The step name to subscribe to.
         * @param callable $callback  The callback to execute.
         */
        public function on_before_export($step_name, $callback)
        {
        }
        /**
         * Add export result to the schema array.
         *
         * @param array      $schema Schema array to add steps to.
         * @param array|Step $step   Step or array of steps to add.
         */
        private function add_result_to_schema(array &$schema, $step): void
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\Exporters {
    /**
     * Interface StepExporter
     *
     * A Step Exporter is responsible collecting data needed for a Step object and exporting it.
     * Refer to the Step class for the data needed as each step may require different data.
     */
    interface StepExporter
    {
        /**
         * Collect data needed for a Step object and export it.
         *
         * @return Step
         */
        public function export();
        /**
         * Returns the name of the step class it exports.
         *
         * @return string
         */
        public function get_step_name();
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities(): bool;
    }
    /**
     * Class ExportInstallPluginSteps
     *
     * @package Automattic\WooCommerce\Blueprint\Exporters
     */
    class ExportInstallPluginSteps implements \Automattic\WooCommerce\Blueprint\Exporters\StepExporter
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Filter callback.
         *
         * @var callable
         */
        private $filter_callback;
        /**
         * Whether to include private plugins in the export.
         *
         * @var bool Whether to include private plugins in the export.
         */
        private bool $include_private_plugins = false;
        /**
         * Set whether to include private plugins in the export.
         *
         * @param bool $boolean Whether to include private plugins.
         */
        public function include_private_plugins(bool $boolean)
        {
        }
        /**
         * Register a filter callback to filter the plugins to export.
         *
         * @param callable $callback Filter callback.
         *
         * @return void
         */
        public function filter(callable $callback)
        {
        }
        /**
         * Export the steps required to install plugins.
         *
         * @return array The array of InstallPlugin steps.
         */
        public function export()
        {
        }
        /**
         * Sort plugins by dependencies -- put the dependencies at the top.
         *
         * @param array $plugins List of plugins to sort (from wp_get_plugins function).
         *
         * @return array
         */
        public function sort_plugins_by_dep(array $plugins)
        {
        }
        /**
         * Get the name of the step.
         *
         * @return string The step name.
         */
        public function get_step_name()
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities(): bool
        {
        }
    }
    /**
     * Class ExportInstallThemeSteps
     *
     * Exporter for the InstallTheme step.
     *
     * @package Automattic\WooCommerce\Blueprint\Exporters
     */
    class ExportInstallThemeSteps implements \Automattic\WooCommerce\Blueprint\Exporters\StepExporter
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Filter callback.
         *
         * @var callable
         */
        private $filter_callback;
        /**
         * Register a filter callback to filter the plugins to export.
         *
         * @param callable $callback Filter callback.
         *
         * @return void
         */
        public function filter(callable $callback)
        {
        }
        /**
         * Export the steps.
         *
         * @return array
         */
        public function export()
        {
        }
        /**
         * Get the step name.
         *
         * @return string
         */
        public function get_step_name()
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities(): bool
        {
        }
    }
    /**
     * Allows a step to have an alias.
     *
     * An alias is useful for selective export.
     *
     * Let's say you have three exporters and all of them use `setSiteOptions` step.
     *
     * Step A: Exports options from WooCommerce -> Settings
     * Step B: Exports options for the core profiler selection.
     * Step C: Exports options for the task list.
     *
     * You also have a UI where a client can select which steps to export. In this case, we have three checkboxes.
     *
     * [ ] WooCommerce Settings
     * [ ] WooCommerce Core Profiler
     * [ ] WooCommerce Task List
     *
     * Without alias, the client would see three `setSiteOptions` steps and it's not possible
     * to distinguish between them from the ExportSchema class.
     *
     * With alias, you can give each step a unique alias while keeping the step name the same.
     *
     * @todo Link to an example class that uses this interface.
     *
     * Interface HasAlias
     */
    interface HasAlias
    {
        /**
         * Get the alias for the step.
         *
         * @return string The alias for the step.
         */
        public function get_alias();
    }
}
namespace Automattic\WooCommerce\Blueprint {
    /**
     * Class ImportSchema
     *
     * Handles the import schema functionality for WooCommerce.
     *
     * @package Automattic\WooCommerce\Blueprint
     */
    class ImportSchema
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * JsonSchema object.
         *
         * @var JsonSchema The schema instance.
         */
        private \Automattic\WooCommerce\Blueprint\Schemas\JsonSchema $schema;
        /**
         * Validator object.
         *
         * @var Validator The JSON schema validator instance.
         */
        private \Opis\JsonSchema\Validator $validator;
        /**
         * ImportSchema constructor.
         *
         * @param JsonSchema     $schema The schema instance.
         * @param Validator|null $validator The validator instance, optional.
         */
        public function __construct(\Automattic\WooCommerce\Blueprint\Schemas\JsonSchema $schema, ?\Opis\JsonSchema\Validator $validator = null)
        {
        }
        /**
         * Get the schema.
         *
         * @return JsonSchema The schema.
         */
        public function get_schema()
        {
        }
        /**
         * Create an ImportSchema instance from a file.
         *
         * @param string $file The file path.
         * @return ImportSchema The created ImportSchema instance.
         *
         * @throws \RuntimeException If the JSON file cannot be read.
         * @throws \InvalidArgumentException If the JSON is invalid or missing 'steps' field.
         */
        public static function create_from_file($file)
        {
        }
        /**
         * Create an ImportSchema instance from a JSON file.
         *
         * @param string $json_path The JSON file path.
         * @return ImportSchema The created ImportSchema instance.
         *
         * @throws \RuntimeException If the JSON file cannot be read.
         * @throws \InvalidArgumentException If the JSON is invalid or missing 'steps' field.
         */
        public static function create_from_json($json_path)
        {
        }
        /**
         * Import the schema steps.
         *
         * @return StepProcessorResult[]
         */
        public function import()
        {
        }
    }
    /**
     * Class ImportStep
     *
     * Import a single step from a JSON definition.
     *
     * @package Automattic\WooCommerce\Blueprint
     */
    class ImportStep
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Step definition.
         *
         * @var object The step definition.
         */
        private object $step_definition;
        /**
         * Validator object.
         *
         * @var Validator The JSON schema validator instance.
         */
        private \Opis\JsonSchema\Validator $validator;
        /**
         * Built-in step processors.
         *
         * @var BuiltInStepProcessors The built-in step processors instance.
         */
        private \Automattic\WooCommerce\Blueprint\BuiltInStepProcessors $builtin_step_processors;
        /**
         * Importers.
         *
         * @var array|mixed The importers.
         */
        private array $importers;
        /**
         * Indexed importers.
         *
         * @var array The indexed importers by step name.
         */
        private array $indexed_importers;
        /**
         * ImportStep constructor.
         *
         * @param object         $step_definition The step definition.
         * @param Validator|null $validator The validator instance, optional.
         */
        public function __construct($step_definition, ?\Opis\JsonSchema\Validator $validator = null)
        {
        }
        /**
         * Import the schema steps.
         *
         * @return StepProcessorResult
         */
        public function import()
        {
        }
        /**
         * Check if the step can be imported.
         *
         * @param StepProcessorResult $result The result object to add messages to.
         *
         * @return bool True if the step can be imported, false otherwise.
         */
        protected function can_import(&$result)
        {
        }
        /**
         * Validate the step schemas.
         *
         * @param StepProcessor       $importer The importer.
         * @param StepProcessorResult $result The result object to add messages to.
         *
         * @return bool True if the step schemas are valid, false otherwise.
         */
        protected function validate_step_schemas(\Automattic\WooCommerce\Blueprint\StepProcessor $importer, \Automattic\WooCommerce\Blueprint\StepProcessorResult $result)
        {
        }
    }
    /**
     * Interface StepProcessor
     */
    interface StepProcessor
    {
        /**
         * Process the schema.
         *
         * @param object $schema The schema to process.
         *
         * @return StepProcessorResult
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult;
        /**
         * Get the step class.
         *
         * @return string
         */
        public function get_step_class(): string;
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool;
    }
    trait UsePluginHelpers
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Activate a plugin by its slug.
         *
         * Searches for the plugin with the specified slug in the installed plugins
         * and activates it.
         *
         * @param string $slug The slug of the plugin to activate.
         *
         * @return false|null|WP_Error Null on success, WP_Error on invalid file, false if not found.
         */
        public function activate_plugin_by_slug($slug)
        {
        }
        /**
         * Check if a plugin with the specified slug is installed.
         *
         * @param string $slug The slug of the plugin to check.
         *
         * @return bool
         */
        public function is_plugin_dir($slug)
        {
        }
        /**
         * Deactivate and delete a plugin by its slug.
         *
         * Searches for the plugin with the specified slug in the installed plugins,
         * deactivates it if active, and then deletes it.
         *
         * @param string $slug The slug of the plugin to delete.
         *
         * @return bool|WP_Error True if the plugin was deleted, false otherwise.
         */
        public function delete_plugin_by_slug($slug)
        {
        }
        /**
         * Deactivate a plugin by its slug.
         *
         * Searches for the plugin with the specified slug in the installed plugins
         * and deactivates it.
         *
         * @param string $slug The slug of the plugin to deactivate.
         *
         * @return bool True if the plugin was deactivated, false otherwise.
         */
        public function deactivate_plugin_by_slug($slug)
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\Importers {
    /**
     * Class ImportActivatePlugin
     */
    class ImportActivatePlugin implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UsePluginHelpers;
        /**
         * Process the schema.
         *
         * @param object $schema The schema to process.
         *
         * @return StepProcessorResult
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Get the step class.
         *
         * @return string
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
    }
    /**
     * Class ImportActivateTheme
     *
     * @package Automattic\WooCommerce\Blueprint\Importers
     */
    class ImportActivateTheme implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UsePluginHelpers;
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Process the step.
         *
         * @param object $schema The schema for the step.
         *
         * @return StepProcessorResult
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Returns the class name of the step this processor handles.
         *
         * @return string The class name of the step this processor handles.
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
    }
    /**
     * Class ImportInstallPlugin
     *
     * Handles the installation and activation of plugins based on a schema.
     */
    class ImportInstallPlugin implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Resource storage instance for handling plugin files.
         *
         * @var ResourceStorages
         */
        private \Automattic\WooCommerce\Blueprint\ResourceStorages $storage;
        /**
         * Array of paths to installed plugins.
         *
         * @var array
         */
        private array $installed_plugin_paths = array();
        /**
         * Constructor.
         *
         * @param ResourceStorages $storage Resource storage instance.
         */
        public function __construct(\Automattic\WooCommerce\Blueprint\ResourceStorages $storage)
        {
        }
        /**
         * Processes the schema to install and optionally activate a plugin.
         *
         * @param object $schema Schema object containing plugin information.
         * @return StepProcessorResult Result of the processing.
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Installs a plugin from the given local path.
         *
         * @param string $local_plugin_path Path to the local plugin file.
         * @return bool|WP_Error True on success, WP_Error on failure.
         */
        protected function install($local_plugin_path)
        {
        }
        /**
         * Activates an installed plugin by its slug.
         *
         * @param string $slug Plugin slug.
         * @return \WP_Error|null WP_Error on failure, null on success.
         */
        protected function activate($slug)
        {
        }
        /**
         * Retrieves an array of installed plugins and their paths.
         *
         * @return array Array of installed plugins and their paths.
         */
        protected function get_installed_plugins_paths()
        {
        }
        /**
         * Returns the class name of the step being processed.
         *
         * @return string Class name of the step.
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
    }
    /**
     * Class ImportInstallTheme
     *
     * This class handles the import process for installing themes.
     *
     * @package Automattic\WooCommerce\Blueprint\Importers
     */
    class ImportInstallTheme implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Collection of resource storages.
         *
         * @var ResourceStorages The resource storage used for downloading themes.
         */
        private \Automattic\WooCommerce\Blueprint\ResourceStorages $storage;
        /**
         * The result of the step processing.
         *
         * @var StepProcessorResult The result of the step processing.
         */
        private \Automattic\WooCommerce\Blueprint\StepProcessorResult $result;
        /**
         * ImportInstallTheme constructor.
         *
         * @param ResourceStorages $storage The resource storage used for downloading themes.
         */
        public function __construct(\Automattic\WooCommerce\Blueprint\ResourceStorages $storage)
        {
        }
        /**
         * Process the schema to install the theme.
         *
         * @param object $schema The schema containing theme installation details.
         *
         * @return StepProcessorResult The result of the step processing.
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Attempt to activate the theme if the schema specifies to do so.
         *
         * @param object $schema installTheme schema.
         *
         * @return void
         */
        protected function activate_theme($schema)
        {
        }
        /**
         * Install the theme from the local path.
         *
         * @param string $local_path The local path of the theme to be installed.
         *
         * @return bool True if the installation was successful, false otherwise.
         */
        protected function install($local_path)
        {
        }
        /**
         * Get the class name of the step.
         *
         * @return string The class name of the step.
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
    }
    /**
     * Processes SQL execution steps in the Blueprint.
     *
     * This step executes SQL supplied by the imported file against the site's
     * database. Importing a Blueprint that contains it is equivalent to letting the
     * author of that file run queries on the store, and the only access control is
     * check_step_capabilities() below.
     *
     * The checks in this class inspect the query as text, so they cannot decide what
     * a statement will actually do: the same write can be expressed in forms the
     * patterns here do not match. They exist to catch mistakes and casual misuse and
     * must not be relied on as a security boundary — do not extend them in the
     * belief that enough patterns will make them one.
     *
     * The boundary is the decision to import the file. That decision is where the
     * control belongs, so the import screen lists what a Blueprint will do —
     * including how many queries it runs — before any step executes, and states that
     * a Blueprint should only be imported from a trusted source. Anything that
     * weakens that disclosure weakens the actual protection here.
     *
     * @package Automattic\WooCommerce\Blueprint\Importers
     */
    class ImportRunSql implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UsePluginHelpers;
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * List of allowed SQL query types.
         *
         * @var array
         */
        private const ALLOWED_QUERY_TYPES = array('INSERT', 'UPDATE', 'REPLACE INTO');
        /**
         * Process the SQL execution step.
         *
         * Runs the text-level checks — statement type, comment patterns, injection
         * patterns, protected tables and capability-related option rows — and then
         * executes the query in a transaction. See the class docblock for what those
         * checks are and are not: they reject recognisable misuse, they do not
         * constrain a determined author of the imported file.
         *
         * @param object $schema The schema containing the SQL query to execute.
         * @return StepProcessorResult The result of the SQL execution.
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Returns the class name of the step this processor handles.
         *
         * @return string The class name of the step this processor handles.
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
        /**
         * Check if the SQL query type is allowed.
         *
         * @param string $sql_content The SQL query to check.
         * @return bool True if the query type is allowed, false otherwise.
         */
        private function is_allowed_query_type(string $sql_content): bool
        {
        }
        /**
         * Check for suspicious comment patterns that might hide malicious code.
         *
         * This method detects various types of SQL comments that might be used
         * to hide malicious SQL commands or bypass security filters.
         *
         * @param string $sql_content The SQL query to check.
         * @return bool True if suspicious comments found, false otherwise.
         */
        private function contains_suspicious_comments(string $sql_content): bool
        {
        }
        /**
         * Check for common SQL injection patterns.
         *
         * @param string $sql_content The SQL query to check.
         * @return bool True if potential injection patterns found, false otherwise.
         */
        private function contains_sql_injection_patterns(string $sql_content): bool
        {
        }
        /**
         * Check if the SQL query affects protected user tables.
         *
         * @param string $sql_content The SQL query to check.
         * @return bool True if the query affects protected tables, false otherwise.
         */
        private function affects_protected_tables(string $sql_content): bool
        {
        }
        /**
         * Check if the SQL query affects user capabilities in wp_options.
         *
         * @param string $sql_content The SQL query to check.
         * @return bool True if the query affects user capabilities, false otherwise.
         */
        private function affects_user_capabilities(string $sql_content): bool
        {
        }
    }
    /**
     * Class ImportSetSiteOptions
     *
     * Importer for the SetSiteOptions step.
     *
     * @package Automattic\WooCommerce\Blueprint\Importers
     */
    class ImportSetSiteOptions implements \Automattic\WooCommerce\Blueprint\StepProcessor
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * List of WordPress options that should not be modified.
         *
         * Entries must be lowercase so normalised keys can be compared directly before
         * the database-collation check.
         *
         * @var array<string>
         */
        private const RESTRICTED_OPTIONS = array('siteurl', 'home', 'active_plugins', 'template', 'stylesheet', 'admin_email', 'unfiltered_html', 'users_can_register', 'default_role', 'db_version', 'cron', 'rewrite_rules', 'wp_user_roles');
        /**
         * Process the step.
         *
         * @param object $schema The schema to process.
         *
         * @return StepProcessorResult
         */
        public function process($schema): \Automattic\WooCommerce\Blueprint\StepProcessorResult
        {
        }
        /**
         * Find restricted option names among imported keys.
         *
         * @param array<int|string> $keys Option keys from the blueprint.
         *
         * @return array<int|string, bool> Restricted option names as keys.
         */
        private function get_restricted_option_names(array $keys): array
        {
        }
        /**
         * Normalise an option name for comparison against RESTRICTED_OPTIONS.
         *
         * Mirrors the trimming WordPress applies to option names, and lowercases so the
         * comparison matches the case-insensitive collation the database uses.
         *
         * @param string $key The option key to normalise.
         *
         * @return string
         */
        private static function normalize_option_name($key): string
        {
        }
        /**
         * Match candidates against restricted names using the options table collation.
         *
         * The empty option_name branches give both derived tables the real column type and
         * collation without requiring a restricted option row to exist.
         *
         * @param array<string> $candidate_names Trimmed option names from the blueprint.
         *
         * @return array<int> Indexes of candidates that match a restricted option.
         */
        private function get_collation_restricted_option_indexes(array $candidate_names): array
        {
        }
        /**
         * Get the step class.
         *
         * @return string
         */
        public function get_step_class(): string
        {
        }
        /**
         * Check if the current user has the required capabilities for this step.
         *
         * @param object $schema The schema to process.
         *
         * @return bool True if the user has the required capabilities. False otherwise.
         */
        public function check_step_capabilities($schema): bool
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint {
    /**
     * Class Logger
     */
    class Logger
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * WooCommerce logger class instance.
         *
         * @var \WC_Logger_Interface
         */
        private $logger;
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Log a message as a debug log entry.
         *
         * @param string $message The message to log.
         * @param string $level   The log level.
         * @param array  $context The context of the log.
         */
        public function log(string $message, string $level = \WC_Log_Levels::DEBUG, $context = array())
        {
        }
        /**
         * Log the start of an export operation.
         *
         * @param array $exporters Array of exporters.
         */
        public function start_export(array $exporters)
        {
        }
        /**
         * Log the completion of an export operation.
         *
         * @param array $exporters Array of exporters.
         */
        public function complete_export(array $exporters)
        {
        }
        /**
         * Extract export step names and exporter classes from exporters.
         *
         * @param array $exporters Array of exporters.
         * @return array Associative array with 'steps' and 'exporters' keys.
         */
        private function get_export_data(array $exporters)
        {
        }
        /**
         * Log an export step failure.
         *
         * @param string     $step_name The name of the step that failed.
         * @param \Throwable $exception The exception that was thrown.
         */
        public function export_step_failed(string $step_name, \Throwable $exception)
        {
        }
        /**
         * Log the start of an import step.
         *
         * @param string $step_name      The name of the step being imported.
         * @param string $importer_class The class name of the importer.
         */
        public function start_import(string $step_name, string $importer_class)
        {
        }
        /**
         * Log the successful completion of an import step.
         *
         * @param string              $step_name The name of the step that was imported.
         * @param StepProcessorResult $result    The result of the import.
         */
        public function complete_import(string $step_name, \Automattic\WooCommerce\Blueprint\StepProcessorResult $result)
        {
        }
        /**
         * Log an import step failure.
         *
         * @param string              $step_name The name of the step that failed.
         * @param StepProcessorResult $result    The result of the import.
         */
        public function import_step_failed(string $step_name, \Automattic\WooCommerce\Blueprint\StepProcessorResult $result)
        {
        }
    }
    /**
     * Class ResourceStorages
     */
    class ResourceStorages
    {
        /**
         * Storage collection.
         *
         * @var ResourceStorages[]
         */
        protected array $storages = array();
        /**
         * Add a downloader.
         *
         * @param ResourceStorage $downloader The downloader to add.
         *
         * @return void
         */
        public function add_storage(\Automattic\WooCommerce\Blueprint\ResourceStorages\ResourceStorage $downloader)
        {
        }
        /**
         * Check if the resource is supported.
         *
         * @param string $resource_type The resource type to check.
         *
         * @return bool
         */
        public function is_supported_resource($resource_type)
        {
        }
        /**
         * Download the resource.
         *
         * @param string $slug The slug of the resource to download.
         * @param string $resource_type The resource type to download.
         *
         * @return false|string
         */
        public function download($slug, $resource_type)
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\ResourceStorages {
    /**
     * Interface ResourceStorage
     *
     * ResourceStorage is an abstraction layer for various storages for WordPress files
     * such as plugins and themes. It provides a common interface for downloading
     * the files whether they are stored locally or remotely.
     *
     * @package Automattic\WooCommerce\Blueprint\ResourceStorages
     */
    interface ResourceStorage
    {
        /**
         * Return supported resource type.
         *
         * @return string
         */
        public function get_supported_resource(): string;
        /**
         * Download the resource.
         *
         * @param string $slug resource slug.
         *
         * @return string|null downloaded local path.
         */
        public function download($slug): ?string;
    }
    /**
     * Class LocalPluginResourceStorage
     */
    class LocalPluginResourceStorage implements \Automattic\WooCommerce\Blueprint\ResourceStorages\ResourceStorage
    {
        /**
         * Paths to the directories containing the plugins.
         *
         * @var array The paths to the directories containing the plugins.
         */
        protected array $paths = array();
        /**
         * Suffix of the plugin files.
         *
         * @var string The suffix of the plugin files.
         */
        protected string $suffix = 'plugins';
        /**
         * LocalPluginResourceStorage constructor.
         *
         * @param string $path The path to the directory containing the plugins.
         */
        public function __construct($path)
        {
        }
        /**
         * Local plugins are already included (downloaded) in the zip file.
         * Return the full path.
         *
         * @param string $slug The slug of the plugin to be downloaded.
         *
         * @return string|null
         */
        public function download($slug): ?string
        {
        }
        /**
         * Get the supported resource.
         *
         * @return string The supported resource.
         */
        public function get_supported_resource(): string
        {
        }
    }
    /**
     * Class LocalThemeResourceStorage
     */
    class LocalThemeResourceStorage extends \Automattic\WooCommerce\Blueprint\ResourceStorages\LocalPluginResourceStorage
    {
        /**
         * The suffix.
         *
         * @var string The suffix.
         */
        protected string $suffix = 'themes';
        /**
         * Get the supported resource.
         *
         * @return string The supported resource.
         */
        public function get_supported_resource(): string
        {
        }
    }
    /**
     * Class OrgPluginResourceStorage
     *
     * This class handles the storage and downloading of plugins from wordpress.org.
     *
     * @package Automattic\WooCommerce\Blueprint\ResourceStorages
     */
    class OrgPluginResourceStorage implements \Automattic\WooCommerce\Blueprint\ResourceStorages\ResourceStorage
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * Download the plugin from wordpress.org
         *
         * @param string $slug The slug of the plugin to be downloaded.
         *
         * @return string|false The path to the downloaded plugin file, or false on failure.
         */
        public function download($slug): ?string
        {
        }
        /**
         * Download the file from the given URL.
         *
         * @param string $url The URL to download the file from.
         *
         * @return string|WP_Error The path to the downloaded file, or WP_Error on failure.
         */
        protected function download_url($url)
        {
        }
        /**
         * Get the download link for a plugin from wordpress.org.
         *
         * @param string $slug The slug of the plugin.
         *
         * @return string|null The download link, or null if not found.
         */
        protected function get_download_link($slug): ?string
        {
        }
        /**
         * Get the supported resource type.
         *
         * @return string The supported resource type.
         */
        public function get_supported_resource(): string
        {
        }
    }
    /**
     * Class OrgThemeResourceStorage
     */
    class OrgThemeResourceStorage extends \Automattic\WooCommerce\Blueprint\ResourceStorages\OrgPluginResourceStorage
    {
        /**
         * Get the download link.
         *
         * @param string $slug The slug of the theme to be downloaded.
         *
         * @return string|null The download link.
         */
        protected function get_download_link($slug): ?string
        {
        }
        /**
         * Get the supported resource.
         *
         * @return string The supported resource.
         */
        public function get_supported_resource(): string
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\ResultFormatters {
    /**
     * Class CliResultFormatter
     */
    class CliResultFormatter
    {
        /**
         * The results to format.
         *
         * @var StepProcessorResult[]
         */
        private array $results;
        /**
         * CliResultFormatter constructor.
         *
         * @param array $results The results to format.
         */
        public function __construct(array $results)
        {
        }
        /**
         * Format the results.
         *
         * @param string $message_type The message type to format.
         *
         * @return void
         *
         * @throws \Exception If WP CLI Utils is not found.
         */
        public function format($message_type = 'debug')
        {
        }
        /**
         * Check if all results are successful.
         *
         * @return bool True if all results are successful, false otherwise.
         */
        public function is_success()
        {
        }
    }
    /**
     * Class JsonResultFormatter
     */
    class JsonResultFormatter
    {
        /**
         * The results to format.
         *
         * @var StepProcessorResult[]
         */
        private array $results;
        /**
         * JsonResultFormatter constructor.
         *
         * @param array $results The results to format.
         */
        public function __construct(array $results)
        {
        }
        /**
         * Format the results.
         *
         * @param string $message_type The message type to format.
         *
         * @return array
         */
        public function format($message_type = 'all')
        {
        }
        /**
         * Check if all results are successful.
         *
         * @return bool True if all results are successful, false otherwise.
         */
        public function is_success()
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\Schemas {
    /**
     * Class JsonSchema
     */
    class JsonSchema
    {
        use \Automattic\WooCommerce\Blueprint\UseWPFunctions;
        /**
         * The schema.
         *
         * @var object The schema.
         */
        protected $schema;
        /**
         * JsonSchema constructor.
         *
         * @param string $json_path The path to the JSON file.
         *
         * @throws \RuntimeException If the JSON file cannot be read.
         * @throws \InvalidArgumentException If the JSON is invalid or missing 'steps' field.
         */
        public function __construct($json_path)
        {
        }
        /**
         * Returns the steps from the schema.
         *
         * @return array
         */
        public function get_steps()
        {
        }
        /**
         * Returns steps by name.
         *
         * @param string $name The name of the step.
         *
         * @return array
         */
        public function get_step($name)
        {
        }
        /**
         * Just makes sure that the JSON contains 'steps' field.
         *
         * We're going to validate 'steps' later because we can't know the exact schema
         * ahead of time. 3rd party plugins can add their step processors.
         *
         * @return bool[
         */
        public function validate()
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint {
    /**
     * A class returned by StepProcessor classes containing result of the process and messages.
     */
    class StepProcessorResult
    {
        const MESSAGE_TYPES = array('error', 'info', 'debug', 'warn');
        /**
         * Messages
         *
         * @var array $messages
         */
        private array $messages = array();
        /**
         * Indicate whether the process was success or not
         *
         * @var bool $success
         */
        private bool $success;
        /**
         * Step name
         *
         * @var string $step_name
         */
        private string $step_name;
        /**
         * Construct.
         *
         * @param bool   $success Indicate whether the process was success or not.
         * @param string $step_name The name of the step.
         */
        public function __construct(bool $success, string $step_name)
        {
        }
        /**
         * Get messages.
         *
         * @param string $step_name The name of the step.
         *
         * @return void
         */
        public function set_step_name($step_name)
        {
        }
        /**
         * Create a new instance with $success = true.
         *
         * @param string $stp_name The name of the step.
         *
         * @return StepProcessorResult
         */
        public static function success(string $stp_name): self
        {
        }
        /**
         * Add a new message.
         *
         * @param string $message message.
         * @param string $type one of error, info.
         *
         * @throws InvalidArgumentException When incorrect type is given.
         * @return void
         */
        public function add_message(string $message, string $type = 'error')
        {
        }
        /**
         * Merge messages from another StepProcessorResult instance.
         *
         * @param StepProcessorResult $other The other StepProcessorResult instance.
         *
         * @return void
         */
        public function merge_messages(\Automattic\WooCommerce\Blueprint\StepProcessorResult $other)
        {
        }
        /**
         * Add a new error message.
         *
         * @param string $message message.
         *
         * @return void
         */
        public function add_error(string $message)
        {
        }
        /**
         * Add a new debug message.
         *
         * @param string $message message.
         *
         * @return void
         */
        public function add_debug(string $message)
        {
        }
        /**
         * Add a new info message.
         *
         * @param string $message message.
         *
         * @return void
         */
        public function add_info(string $message)
        {
        }
        /**
         * Add a new warn message.
         *
         * @param string $message message.
         *
         * @return void
         */
        public function add_warn(string $message)
        {
        }
        /**
         * Filter messages.
         *
         * @param string $type one of all, error, and info.
         *
         * @return array
         */
        public function get_messages(string $type = 'all'): array
        {
        }
        /**
         * Check to see if the result was success.
         *
         * @return bool
         */
        public function is_success(): bool
        {
        }
        /**
         * Get the name of the step.
         *
         * @return string The name of the step.
         */
        public function get_step_name()
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint\Steps {
    /**
     * Abstract class Step
     *
     * This class defines the structure for a Step that requires arguments to perform an action.
     * You can think it as a function described in JSON format.
     *
     * A Step should also be capable of returning formatted data that can be imported later.
     * Additionally, a Step can validate data.
     */
    abstract class Step
    {
        /**
         * Meta values for the step.
         *
         * @var array $meta_values
         */
        protected array $meta_values = array();
        /**
         * Get the step name.
         *
         * @return string
         */
        abstract public static function get_step_name(): string;
        /**
         * Get the schema for this step.
         *
         * @param int $version The schema version.
         *
         * @return array
         */
        abstract public static function get_schema(int $version = 1): array;
        /**
         * Prepare the JSON array for this step.
         *
         * @return array The JSON array for the step.
         */
        abstract public function prepare_json_array(): array;
        /**
         * Set meta values for the step.
         *
         * @param array $meta_values The meta values.
         *
         * @return void
         */
        public function set_meta_values(array $meta_values)
        {
        }
        /**
         * Get the JSON array for the step.
         *
         * @return mixed
         */
        public function get_json_array()
        {
        }
    }
    /**
     * Class ActivatePlugin
     *
     * @package Automattic\WooCommerce\Blueprint\Steps
     */
    class ActivatePlugin extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * The name of the plugin to be activated.
         *
         * @var string The name of the plugin to be activated.
         */
        private string $plugin_name;
        /**
         * The path to the plugin file relative to the plugins directory.
         *
         * @var string  The path to the plugin file relative to the plugins directory.
         */
        private string $plugin_path;
        /**
         * ActivatePlugin constructor.
         *
         * @param string $plugin_path Path to the plugin file relative to the plugins directory.
         * @param string $plugin_name The name of the plugin to be activated.
         */
        public function __construct($plugin_path, $plugin_name = '')
        {
        }
        /**
         * Returns the name of this step.
         *
         * @return string The step name.
         */
        public static function get_step_name(): string
        {
        }
        /**
         * Returns the schema for the JSON representation of this step.
         *
         * @param int $version The version of the schema to return.
         * @return array The schema array.
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Prepares an associative array for JSON encoding.
         *
         * @return array Array of data to be encoded as JSON.
         */
        public function prepare_json_array(): array
        {
        }
    }
    /**
     * Class ActivateTheme
     *
     * @package Automattic\WooCommerce\Blueprint\Steps
     */
    class ActivateTheme extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * The name of the theme to be activated.
         *
         * @var string The name of the theme to be activated.
         */
        private string $theme_folder_name;
        /**
         * ActivateTheme constructor.
         *
         * @param string $theme_folder_name The name of the theme to be activated.
         */
        public function __construct($theme_folder_name)
        {
        }
        /**
         * Returns the name of this step.
         *
         * @return string The step name.
         */
        public static function get_step_name(): string
        {
        }
        /**
         * Returns the schema for the JSON representation of this step.
         *
         * @param int $version The version of the schema to return.
         * @return array The schema array.
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Prepares an associative array for JSON encoding.
         *
         * @return array Array of data to be encoded as JSON.
         */
        public function prepare_json_array(): array
        {
        }
    }
    /**
     * Class InstallPlugin
     *
     * This class represents a step in the installation process of a WooCommerce plugin.
     * It includes methods to prepare the data for the plugin installation step and to provide
     * the schema for the JSON representation of this step.
     *
     * @package Automattic\WooCommerce\Blueprint\Steps
     */
    class InstallPlugin extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * The slug of the plugin to be installed.
         *
         * @var string The slug of the plugin to be installed.
         */
        private string $slug;
        /**
         * The resource URL or path to the plugin's ZIP file.
         *
         * @var string The resource URL or path to the plugin's ZIP file.
         */
        private string $resource;
        /**
         * Additional options for the plugin installation.
         *
         * @var array Additional options for the plugin installation.
         */
        private array $options;
        /**
         * InstallPlugin constructor.
         *
         * @param string $slug The slug of the plugin to be installed.
         * @param string $resource The resource URL or path to the plugin's ZIP file.
         * @param array  $options Additional options for the plugin installation.
         */
        // phpcs:ignore
        public function __construct($slug, $resource, array $options = array())
        {
        }
        /**
         * Prepares an associative array for JSON encoding.
         *
         * @return array Array representing this installation step.
         */
        public function prepare_json_array(): array
        {
        }
        /**
         * Returns the schema for the JSON representation of this step.
         *
         * @param int $version The version of the schema to return.
         * @return array The schema array.
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Returns the name of this step.
         *
         * @return string The step name.
         */
        public static function get_step_name(): string
        {
        }
    }
    /**
     * Class InstallTheme
     *
     * This class represents a step in the installation process of a WooCommerce theme.
     * It includes methods to prepare the data for the theme installation step and to provide
     * the schema for the JSON representation of this step.
     *
     * @package Automattic\WooCommerce\Blueprint\Steps
     */
    class InstallTheme extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * The slug of the theme to be installed.
         *
         * @var string The slug of the theme to be installed.
         */
        private string $slug;
        /**
         * The resource URL or path to the theme's ZIP file.
         *
         * @var string The resource URL or path to the theme's ZIP file.
         */
        private string $resource;
        /**
         * Additional options for the theme installation.
         *
         * @var array Additional options for the theme installation.
         */
        private array $options;
        /**
         * InstallTheme constructor.
         *
         * @param string $slug The slug of the theme to be installed.
         * @param string $resource The resource URL or path to the theme's ZIP file.
         * @param array  $options Additional options for the theme installation.
         */
        // phpcs:ignore
        public function __construct($slug, $resource, array $options = array())
        {
        }
        /**
         * Prepares an associative array for JSON encoding.
         *
         * @return array The JSON-encoded array representing this installation step.
         */
        public function prepare_json_array(): array
        {
        }
        /**
         * Returns the schema for the JSON representation of this step.
         *
         * @param int $version The version of the schema to return.
         * @return array The schema array.
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Returns the name of this step.
         *
         * @return string The step name.
         */
        public static function get_step_name(): string
        {
        }
    }
    /**
     * Class RunSql
     *
     * @package Automattic\WooCommerce\Blueprint\Steps
     */
    class RunSql extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * Placeholder for the database table prefix.
         *
         * Exported SQL uses this placeholder in place of the source site's table
         * prefix. When the Blueprint is imported, the placeholder is replaced with
         * the importing site's prefix, so Blueprints remain portable across sites
         * that use different database table prefixes.
         *
         * @var string
         */
        public const TABLE_PREFIX_PLACEHOLDER = '{WC_BLUEPRINT_TABLE_PREFIX}';
        /**
         * Sql code to run.
         *
         * @var string
         */
        protected string $sql = '';
        /**
         * Name of the sql file.
         *
         * @var string
         */
        protected string $name = 'schema.sql';
        /**
         * Constructor.
         *
         * @param string $sql Sql code to run.
         * @param string $name Name of the sql file.
         */
        public function __construct(string $sql, $name = 'schema.sql')
        {
        }
        /**
         * Build a RunSql step for a database row, using the portable table-prefix
         * placeholder in place of the live database prefix.
         *
         * Pass the unprefixed table name (e.g. 'woocommerce_shipping_zones'). The
         * placeholder is prepended for you, so exported SQL stays portable across
         * sites with different table prefixes. On import, ImportRunSql resolves the
         * placeholder back to the importing site's prefix.
         *
         * @param array  $row   Row data keyed by column name.
         * @param string $table Unprefixed table name.
         * @param string $type  One of insert, insert ignore, replace into.
         * @return self
         */
        public static function from_table_row(array $row, string $table, string $type = 'replace into'): self
        {
        }
        /**
         * Returns the name of this step.
         *
         * @return string The step name.
         */
        public static function get_step_name(): string
        {
        }
        /**
         * Returns the schema for the JSON representation of this step.
         *
         * @param int $version The version of the schema to return.
         * @return array The schema array.
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Prepares an associative array for JSON encoding.
         *
         * @return array Array of data to be encoded as JSON.
         */
        public function prepare_json_array(): array
        {
        }
    }
    /**
     * Set site options step.
     */
    class SetSiteOptions extends \Automattic\WooCommerce\Blueprint\Steps\Step
    {
        /**
         * Site options.
         *
         * @var array site options
         */
        private array $options;
        /**
         * Constructor.
         *
         * @param array $options site options.
         */
        public function __construct(array $options = array())
        {
        }
        /**
         * Get the name of the step.
         *
         * @return string step name
         */
        public static function get_step_name(): string
        {
        }
        /**
         * Get the schema for the step.
         *
         * @param int $version schema version.
         *
         * @return array schema for the step
         */
        public static function get_schema(int $version = 1): array
        {
        }
        /**
         * Prepare the step for JSON serialization.
         *
         * @return array array representation of the step
         */
        public function prepare_json_array(): array
        {
        }
    }
}
namespace Automattic\WooCommerce\Blueprint {
    /**
     * Utility functions.
     */
    class Util
    {
        /**
         * Ensure that the given path is a valid path within the WP_CONTENT_DIR.
         *
         * @param string $path The path to be validated.
         *
         * @return string
         * @throws \InvalidArgumentException If the path is invalid.
         */
        public static function ensure_wp_content_path($path)
        {
        }
        /**
         * Convert an array to an insert SQL query.
         *
         * @param array  $row Array row with key and value.
         * @param string $table Name of the table.
         * @param string $type One of insert, insert ignore, replace into.
         *
         * @return false|string
         */
        public static function array_to_insert_sql($row, $table, $type = 'insert ignore')
        {
        }
        /**
         * Convert a string from snake_case to camelCase.
         *
         * @param string $string_to_convert The string to be converted.
         *
         * @return string
         */
        public static function snake_to_camel($string_to_convert)
        {
        }
        /**
         * Flatten an array.
         *
         * @param array $array_to_flatten The array to be flattened.
         *
         * @return \RecursiveIteratorIterator
         */
        public static function array_flatten($array_to_flatten)
        {
        }
        /**
         * Convert a string from camelCase to snake_case.
         *
         * @param string $input The string to be converted.
         *
         * @return string
         */
        public static function camel_to_snake($input)
        {
        }
        /**
         * Index an array using a callback function.
         *
         * @param array    $array The array to be indexed.
         * @param callable $callback The callback function to be called for each element.
         *
         * @return array
         */
        // phpcs:ignore
        public static function index_array($array, $callback)
        {
        }
        /**
         * Check to see if given string is a valid WordPress plugin slug.
         *
         * @param string $slug The slug to be validated.
         *
         * @return bool
         */
        public static function is_valid_wp_plugin_slug($slug)
        {
        }
        /**
         * Recursively delete a directory.
         *
         * @param string $dir_path The path to the directory.
         *
         * @return void
         * @throws \InvalidArgumentException If $dir_path is not a directory.
         */
        public static function delete_dir($dir_path)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Logger {
    /**
     * Interface for email editor loggers.
     */
    interface Email_Editor_Logger_Interface
    {
        /**
         * System is unusable.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function emergency(string $message, array $context = array()): void;
        /**
         * Action must be taken immediately.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function alert(string $message, array $context = array()): void;
        /**
         * Critical conditions.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function critical(string $message, array $context = array()): void;
        /**
         * Runtime errors that do not require immediate action but should typically
         * be logged and monitored.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function error(string $message, array $context = array()): void;
        /**
         * Exceptional occurrences that are not errors.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function warning(string $message, array $context = array()): void;
        /**
         * Normal but significant events.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function notice(string $message, array $context = array()): void;
        /**
         * Interesting events.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function info(string $message, array $context = array()): void;
        /**
         * Detailed debug information.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function debug(string $message, array $context = array()): void;
        /**
         * Logs with an arbitrary level.
         *
         * @param string $level   The log level.
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function log(string $level, string $message, array $context = array()): void;
    }
    /**
     * Default implementation of the email editor logger that writes to WordPress debug log.
     */
    class Default_Email_Editor_Logger implements \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger_Interface
    {
        /**
         * Log levels.
         */
        public const EMERGENCY = 'emergency';
        public const ALERT = 'alert';
        public const CRITICAL = 'critical';
        public const ERROR = 'error';
        public const WARNING = 'warning';
        public const NOTICE = 'notice';
        public const INFO = 'info';
        public const DEBUG = 'debug';
        /**
         * Path to the log file.
         *
         * @var string
         */
        private $log_file;
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * System is unusable.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function emergency(string $message, array $context = array()): void
        {
        }
        /**
         * Action must be taken immediately.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function alert(string $message, array $context = array()): void
        {
        }
        /**
         * Critical conditions.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function critical(string $message, array $context = array()): void
        {
        }
        /**
         * Runtime errors that do not require immediate action but should typically
         * be logged and monitored.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function error(string $message, array $context = array()): void
        {
        }
        /**
         * Exceptional occurrences that are not errors.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function warning(string $message, array $context = array()): void
        {
        }
        /**
         * Normal but significant events.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function notice(string $message, array $context = array()): void
        {
        }
        /**
         * Interesting events.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function info(string $message, array $context = array()): void
        {
        }
        /**
         * Detailed debug information.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function debug(string $message, array $context = array()): void
        {
        }
        /**
         * Logs with an arbitrary level.
         *
         * @param string $level   The log level.
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function log(string $level, string $message, array $context = array()): void
        {
        }
    }
    /**
     * Email Editor Logger class.
     * A wrapper that sets the logger to use. If no logger is provided, it defaults to the Default_Email_Editor_Logger.
     */
    class Email_Editor_Logger implements \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger_Interface
    {
        /**
         * Logger instance to delegate to.
         *
         * @var Email_Editor_Logger_Interface
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger_Interface $logger;
        /**
         * Constructor.
         *
         * @param Email_Editor_Logger_Interface|null $logger Logger instance.
         */
        public function __construct(?\Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger_Interface $logger = null)
        {
        }
        /**
         * Set the logger.
         *
         * @param Email_Editor_Logger_Interface $logger Logger instance.
         * @return void
         */
        public function set_logger(\Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger_Interface $logger): void
        {
        }
        /**
         * Adds emergency level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function emergency(string $message, array $context = array()): void
        {
        }
        /**
         * Adds alert level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function alert(string $message, array $context = array()): void
        {
        }
        /**
         * Adds critical level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function critical(string $message, array $context = array()): void
        {
        }
        /**
         * Adds error level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function error(string $message, array $context = array()): void
        {
        }
        /**
         * Adds warning level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function warning(string $message, array $context = array()): void
        {
        }
        /**
         * Adds notice level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function notice(string $message, array $context = array()): void
        {
        }
        /**
         * Adds info level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function info(string $message, array $context = array()): void
        {
        }
        /**
         * Adds debug level log message.
         *
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function debug(string $message, array $context = array()): void
        {
        }
        /**
         * Logs with an arbitrary level.
         *
         * @param string $level   The log level.
         * @param string $message The log message.
         * @param array  $context The log context.
         * @return void
         */
        public function log(string $level, string $message, array $context = array()): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Patterns {
    /**
     * Abstract class for block patterns.
     */
    abstract class Abstract_Pattern
    {
        /**
         * Name of the pattern.
         *
         * @var string $name
         */
        protected $name = '';
        /**
         * Namespace of the pattern.
         *
         * @var string $namespace
         */
        protected $namespace = '';
        /**
         * List of block types.
         *
         * @var array $block_types
         */
        protected $block_types = array();
        /**
         * List of template types.
         *
         * @var string[] $template_types
         */
        protected $template_types = array();
        /**
         * List of supported post types.
         *
         * @var string[] $post_types
         */
        protected $post_types = array();
        /**
         * Flag to enable/disable inserter.
         *
         * @var bool $inserter
         */
        protected $inserter = true;
        /**
         * Source of the pattern.
         *
         * @var string $source
         */
        protected $source = 'plugin';
        /**
         * List of categories.
         *
         * @var array $categories
         */
        protected $categories = array();
        /**
         * Viewport width.
         *
         * @var int $viewport_width
         */
        protected $viewport_width = 620;
        /**
         * Get name of the pattern.
         *
         * @return string
         */
        public function get_name(): string
        {
        }
        /**
         * Get namespace of the pattern.
         *
         * @return string
         */
        public function get_namespace(): string
        {
        }
        /**
         * Return properties of the pattern.
         *
         * @return array
         */
        public function get_properties(): array
        {
        }
        /**
         * Get content.
         *
         * @return string
         */
        abstract protected function get_content(): string;
        /**
         * Get title.
         *
         * @return string
         */
        abstract protected function get_title(): string;
        /**
         * Get description.
         *
         * @return string
         */
        protected function get_description(): string
        {
        }
    }
    /**
     * Register block patterns.
     */
    class Patterns
    {
        /**
         * Initialize block patterns.
         *
         * @return void
         */
        public function initialize(): void
        {
        }
        /**
         * Register block pattern category.
         *
         * @return void
         */
        private function register_block_pattern_categories(): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags {
    /**
     * Class based on WP_HTML_Tag_Processor which is extended to replace
     * tokens with their values in the email content.
     *
     * This class was inspired by a concept from the WordPress core,
     * which could help us to avoid refactoring in the future.
     */
    class HTML_Tag_Processor extends \WP_HTML_Tag_Processor
    {
        /**
         * List of deferred updates which will be replaced after calling flush_updates().
         *
         * @var WP_HTML_Text_Replacement[]
         */
        private $deferred_updates = array();
        /**
         * Replaces the token with the new content.
         *
         * @param string $new_content The new content to replace the token.
         */
        public function replace_token(string $new_content): void
        {
        }
        /**
         * Flushes the deferred updates to the lexical updates.
         */
        public function flush_updates(): void
        {
        }
    }
    /**
     * The class represents a personalization tag that contains  all necessary information
     * for replacing the tag with its value and displaying it in the UI.
     */
    class Personalization_Tag
    {
        /**
         * Value type for tags whose callback returns an HTML fragment appropriate to the rendering
         * context it receives. The Personalizer inserts the value untouched — the callback owns escaping.
         */
        public const VALUE_TYPE_HTML = 'html';
        /**
         * Value type for tags whose callback always returns raw plain text. The Personalizer
         * escapes the value as needed for the rendering context (e.g. esc_html() in HTML content).
         */
        public const VALUE_TYPE_TEXT = 'text';
        /**
         * The name of the tag displayed in the UI.
         *
         * @var string
         */
        private string $name;
        /**
         * The token which is used in HTML_Tag_Processor to replace the tag with its value.
         *
         * @var string
         */
        private string $token;
        /**
         * The category of the personalization tag for categorization on the UI.
         *
         * @var string
         */
        private string $category;
        /**
         * The callback function which returns the value of the personalization tag.
         *
         * @var callable
         */
        private $callback;
        /**
         * The attributes which are used in the Personalization Tag UI.
         *
         * @var array
         */
        private array $attributes;
        /**
         * The value that is inserted via the UI. When the value is null the token is generated based on $token attribute and $attributes.
         *
         * @var string
         */
        private string $value_to_insert;
        /**
         * The list of supported post types.
         *
         * @var string[]
         */
        private array $post_types;
        /**
         * The type of value the callback returns — one of the VALUE_TYPE_* constants.
         *
         * @var string
         */
        private string $value_type;
        /**
         * Personalization_Tag constructor.
         *
         * Example usage:
         *   $tag = new Personalization_Tag(
         *     'First Name',
         *     'user:first_name',
         *     'User',
         *      function( $context, $args ) {
         *        return $context['user_firstname'] ?? 'user';
         *      },
         *      array( default => 'user' ),
         *      'user:first default="user"'
         *   );
         *
         * @param string      $name The name of the tag displayed in the UI.
         * @param string      $token The token used in HTML_Tag_Processor to replace the tag with its value.
         * @param string      $category The category of the personalization tag for categorization on the UI.
         * @param callable    $callback The callback function which returns the value of the personalization tag.
         * @param array       $attributes The attributes which are used in the Personalization Tag UI.
         * @param string|null $value_to_insert The value that is inserted via the UI. When the value is null the token is generated based on $token attribute and $attributes.
         * @param string[]    $post_types The list of supported post types.
         * @param string      $value_type The type of value the callback returns — one of the VALUE_TYPE_* constants. Unknown values fall back to VALUE_TYPE_HTML.
         */
        public function __construct(string $name, string $token, string $category, callable $callback, array $attributes = array(), ?string $value_to_insert = null, array $post_types = array(), string $value_type = self::VALUE_TYPE_HTML)
        {
        }
        /**
         * Prevents deserialization of this class to avoid callback replacement attacks.
         *
         * @param array $data The serialized data.
         * @return void
         * @throws \Exception Always throws an exception to prevent deserialization.
         */
        public function __unserialize(array $data): void
        {
        }
        /**
         * Returns the name of the personalization tag.
         *
         * @return string
         */
        public function get_name(): string
        {
        }
        /**
         * Returns the token of the personalization tag.
         *
         * @return string
         */
        public function get_token(): string
        {
        }
        /**
         * Returns the category of the personalization tag.
         *
         * @return string
         */
        public function get_category(): string
        {
        }
        /**
         * Returns the attributes of the personalization tag.
         *
         * @return array
         */
        public function get_attributes(): array
        {
        }
        /**
         * Returns the token to insert via UI in the editor.
         *
         * @return string
         */
        public function get_value_to_insert(): string
        {
        }
        /**
         * Returns the list of supported post types.
         *
         * @return array|string[]
         */
        public function get_post_types(): array
        {
        }
        /**
         * Returns the type of value the callback returns — one of the VALUE_TYPE_* constants.
         *
         * @return string
         */
        public function get_value_type(): string
        {
        }
        /**
         * Returns the callback function of the personalization tag.
         *
         * @return callable
         */
        public function get_callback(): callable
        {
        }
        /**
         * Executes the callback function for the personalization tag.
         *
         * @param mixed $context The context for the personalization tag.
         * @param array $args The additional arguments for the callback.
         * @return string The value of the personalization tag.
         */
        public function execute_callback($context, $args = array()): string
        {
        }
    }
    /**
     * Registry for personalization tags.
     */
    class Personalization_Tags_Registry
    {
        /**
         * Logger instance.
         *
         * @var Email_Editor_Logger
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger;
        /**
         * List of registered personalization tags.
         *
         * @var Personalization_Tag[]
         */
        private $tags = array();
        /**
         * Constructor.
         *
         * @param Email_Editor_Logger $logger Logger instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger)
        {
        }
        /**
         * Initialize the personalization tags registry.
         * This method should be called only once.
         *
         * @return void
         */
        public function initialize(): void
        {
        }
        /**
         * Register a new personalization instance in the registry.
         *
         * @param Personalization_Tag $tag The personalization tag to register.
         * @return void
         */
        public function register(\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tag $tag): void
        {
        }
        /**
         * Unregister a personalization tag by its token or tag instance.
         *
         * @param string|Personalization_Tag $token_or_tag The token string or Personalization_Tag instance to unregister.
         * @return Personalization_Tag|null The unregistered tag or null if not found.
         */
        public function unregister($token_or_tag): ?\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tag
        {
        }
        /**
         * Retrieve a personalization tag by its token.
         * Example: get_by_token( 'user:first_name' ) will return the instance of Personalization_Tag with identical token.
         *
         * @param string $token The token of the personalization tag.
         * @return Personalization_Tag|null The array data or null if not found.
         */
        public function get_by_token(string $token): ?\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tag
        {
        }
        /**
         * Retrieve all registered personalization tags.
         *
         * @return array List of all registered personalization tags.
         */
        public function get_all()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Layout {
    /**
     * This class provides functionality to render inner blocks of a block that supports reduced flex layout.
     */
    class Flex_Layout_Renderer
    {
        /**
         * Render inner blocks in flex layout.
         *
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render_inner_blocks_in_layout(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render the inner blocks as a single, non-wrapping row.
         *
         * This is the default layout: a table row whose cells sit side by side. It's correct whenever
         * the items are known to fit the available width (and it's what every explicitly-sized buttons
         * block uses, since those are shrunk to fit by {@see compute_widths_for_flex_layout()}).
         *
         * @param array             $inner_blocks Inner blocks with computed widths.
         * @param string            $styles Wrapper styles (already includes margin-top and text-align).
         * @param string            $justify Resolved horizontal alignment (left/center/right).
         * @param string            $flex_gap Gap between items (e.g. "16px").
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_single_row_layout(array $inner_blocks, string $styles, string $justify, string $flex_gap, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render the inner blocks so they wrap when they don't fit on one line.
         *
         * Used for auto-width button rows (e.g. a footer navigation menu) whose combined width exceeds
         * the available width. A table row can't reflow in email, so each item is emitted as an
         * inline-block <div>: clients that honor it (Gmail desktop, Apple Mail, most webmail) flow the
         * items and wrap them onto multiple lines instead of stretching the email past its content
         * width. MS Outlook (Word engine) ignores inline-block and can't wrap a row either, so an
         * Outlook-only <br> before each item after the first forces it to stack the buttons vertically
         * — no overflow, at the cost of a vertical list rather than a grid. Fixes NL-737.
         *
         * @param array             $inner_blocks Inner blocks (at least one is auto-width in this path).
         * @param string            $styles Wrapper styles (already includes margin-top and text-align).
         * @param string            $justify Resolved horizontal alignment (left/center/right).
         * @param string            $flex_gap Gap between items (e.g. "16px").
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_wrapping_layout(array $inner_blocks, string $styles, string $justify, string $flex_gap, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Compute widths for blocks in flex layout and decide whether the row must wrap.
         *
         * @param array $parsed_block Parsed block.
         * @param float $flex_gap Flex gap.
         * @return array{0: array, 1: bool} The inner blocks (with computed widths) and whether the row
         *                                  should wrap instead of rendering as a single row.
         */
        private function compute_widths_for_flex_layout(array $parsed_block, float $flex_gap): array
        {
        }
        /**
         * How much of width we will strip to keep some space for the gap
         * This is computed based on CSS rule used in the editor:
         * For block with width set to X percent
         * width: calc(X% - (var(--wp--style--block-gap) * (100 - X)/100)));
         *
         * @param float $block_width Block width in pixels.
         * @param float $flex_gap Flex gap in pixels.
         * @param float $block_width_percent Block width in percent.
         * @return int
         */
        private function get_width_without_gap(float $block_width, float $flex_gap, float $block_width_percent): int
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors {
    /**
     * Interface for postprocessors.
     */
    interface Postprocessor
    {
        /**
         * Postprocess the HTML.
         *
         * @param string $html HTML to postprocess.
         * @return string
         */
        public function postprocess(string $html): string;
    }
    /**
     * Postprocessor that handles border-style declarations to ensure consistent rendering across email clients.
     *
     * This postprocessor addresses two main issues:
     *
     * 1. Normalize border-style declarations:
     *    When using a uniform border-style declaration with non-uniform border-widths,
     *    some email clients (like Outlook) will incorrectly display borders on all sides
     *    even when the width is 0. For example:
     *    `border-color: #000000; border-style: solid; border-width: 0 1px 0 0;`
     *    would render borders on all sides in Outlook. This postprocessor normalizes
     *    the border-style declarations to only set styles for sides where border-width > 0:
     *    `border-color: currentColor; border-width: 0 1px 0 0; border-right-style: solid;`
     *
     * 2. Add fallback border styles:
     *    The block editor provides a default solid style for borders that have a width
     *    but no style specified. This postprocessor adds the same `border-style: solid`
     *    fallback to ensure the email rendering matches what users see in the editor.
     *
     * The postprocessor handles all border cases including:
     * - Shorthand border declarations (border: 1px solid black)
     * - Individual side declarations (border-top, border-right, etc.)
     * - Individual property declarations (border-width, border-style, etc.)
     * - Mixed combinations of the above
     */
    class Border_Style_Postprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Postprocessor
    {
        /**
         * Postprocess the HTML.
         *
         * @param string $html HTML to postprocess.
         * @return string
         */
        public function postprocess(string $html): string
        {
        }
        /**
         * Processes a style string to ensure border-style is set for borders with width > 0 and removes extra border-style properties.
         *
         * @param string $style The style attribute value.
         * @return string
         */
        private function process_style(string $style): string
        {
        }
        /**
         * Expands shorthand border width and style values into individual properties.
         *
         * @param string $value The shorthand border value.
         * @return array<string, string> The expanded border values.
         */
        private function expand_shorthand_value(string $value): array
        {
        }
        /**
         * Extracts the width from a shorthand value.
         *
         * @param string $value The shorthand value.
         * @return string|null The extracted width or null if no width is found.
         */
        private function extract_width_from_shorthand_value(string $value): ?string
        {
        }
        /**
         * Extracts the style from a shorthand value.
         *
         * @param string $value The shorthand value.
         * @return string|null The extracted style or null if no style is found.
         */
        private function extract_style_from_shorthand_value(string $value): ?string
        {
        }
        /**
         * Checks if a border width is nonzero.
         *
         * @param string $width The width value.
         * @return bool
         */
        private function is_nonzero_width(string $width): bool
        {
        }
    }
    /**
     * This postprocessor replaces <mark> tags with <span> tags because mark tags are not supported across all email clients
     */
    class Highlighting_Postprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Postprocessor
    {
        /**
         * Postprocess the HTML.
         *
         * @param string $html HTML to postprocess.
         * @return string
         */
        public function postprocess(string $html): string
        {
        }
    }
    /**
     * In some case the blocks HTML contains CSS variables.
     * For example when spacing is set from a preset the inline styles contain var(--wp--preset--spacing--10), var(--wp--preset--spacing--20) etc.
     * This postprocessor uses variables from theme.json and replaces the CSS variables with their values in final email HTML.
     */
    class Variables_Postprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Postprocessor
    {
        /**
         * Instance of Theme_Controller.
         *
         * @var Theme_Controller Theme controller.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller;
        /**
         * Constructor.
         *
         * @param Theme_Controller $theme_controller Theme controller.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller)
        {
        }
        /**
         * Postprocess the HTML.
         *
         * @param string $html HTML to postprocess.
         * @return string
         */
        public function postprocess(string $html): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors {
    /**
     * Interface Preprocessor
     */
    interface Preprocessor
    {
        /**
         * Method to preprocess the content before rendering
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string, wideSize?: string, allowEditing?: bool, allowCustomContentAndWideSize?: bool}            $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array;
    }
    /**
     * This class sets the width of the blocks based on the layout width or column count.
     * The final width in pixels is stored in the email_attrs array because we would like to avoid changing the original attributes.
     */
    class Blocks_Width_Preprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor
    {
        /**
         * Method to preprocess the content before rendering
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string}                                                                                          $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array
        {
        }
        /**
         * Recursively calculate block widths based on layout and parent padding.
         *
         * At the top level, root padding is zeroed out by preprocess() since it's
         * distributed to individual blocks. Each block that received root padding
         * from the Spacing_Preprocessor has its width reduced accordingly. For
         * nested blocks, the parent block's own padding is subtracted as expected.
         *
         * @param array $parsed_blocks Parsed blocks.
         * @param array $layout Layout settings.
         * @param array $styles Styles with padding from parent context.
         * @param array $variables_map CSS variable names to resolved pixel values.
         * @return array
         */
        private function calculate_widths(array $parsed_blocks, array $layout, array $styles, array $variables_map = array()): array
        {
        }
        // TODO: We could add support for other units like em, rem, etc.
        /**
         * Convert width to pixels
         *
         * @param string $current_width Current width.
         * @param float  $layout_width Layout width.
         * @return float
         */
        private function convert_width_to_pixels(string $current_width, float $layout_width): float
        {
        }
        /**
         * Parse number from string with pixels
         *
         * @param string $value Value with pixels.
         * @return float
         */
        private function parse_number_from_string_with_pixels(string $value): float
        {
        }
        /**
         * Sum a block's left and right border widths.
         *
         * Supports both the shorthand `border.width` and the per-side
         * `border.left.width` / `border.right.width` formats, matching how the
         * columns block border is read elsewhere in this class.
         *
         * @param array $block Parsed block.
         * @return float Combined horizontal border width in pixels.
         */
        private function get_block_horizontal_border(array $block): float
        {
        }
        /**
         * Add missing column widths
         *
         * @param array $columns Columns.
         * @param float $columns_width Columns width.
         * @param array $variables_map CSS variable names to resolved pixel values.
         * @return array
         */
        private function add_missing_column_widths(array $columns, float $columns_width, array $variables_map = array()): array
        {
        }
    }
    /**
     * Class Cleanup_Preprocessor
     */
    class Cleanup_Preprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor
    {
        /**
         * Method to preprocess the content before rendering
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string}                                                                                          $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array
        {
        }
    }
    /**
     * Class Quote_Preprocessor
     */
    class Quote_Preprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor
    {
        /**
         * Method to preprocess the content before rendering
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string}                                                                                          $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array
        {
        }
        /**
         * Recursively process blocks to handle quote block alignment and typography
         *
         * @param array $blocks The blocks to process.
         * @param array $styles The styles from the theme.
         * @return array The processed blocks.
         */
        private function process_blocks(array $blocks, array $styles): array
        {
        }
        /**
         * Apply text alignment to child blocks that don't have their own text alignment set
         *
         * @param array       $blocks The blocks to process.
         * @param string|null $text_align The text alignment to apply.
         * @return array The processed blocks.
         */
        private function apply_alignment_to_children(array $blocks, ?string $text_align = null): array
        {
        }
        /**
         * Apply typography styles to immediate paragraph children
         *
         * @param array $blocks The blocks to process.
         * @param array $quote_typography The typography styles from the quote block.
         * @param array $styles The styles from the theme.
         * @return array The processed blocks.
         */
        private function apply_typography_to_children(array $blocks, array $quote_typography, array $styles): array
        {
        }
    }
    /**
     * Optional interface for preprocessors that need rendering context.
     */
    interface Context_Aware_Preprocessor extends \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor
    {
        /**
         * Method to preprocess the content before rendering with context.
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string, wideSize?: string, allowEditing?: bool, allowCustomContentAndWideSize?: bool}            $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @param Rendering_Context|null                                                                                              $rendering_context Rendering context.
         * @return array
         */
        public function preprocess_with_context(array $parsed_blocks, array $layout, array $styles, ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context = null): array;
    }
    /**
     * This preprocessor is responsible for setting default spacing values for blocks.
     * In the early development phase, we are setting only margin-top for blocks that are not first or last in the columns block.
     */
    class Spacing_Preprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Context_Aware_Preprocessor
    {
        /**
         * Cached post-content block names to avoid repeated apply_filters calls.
         *
         * @var string[]|null
         */
        private ?array $post_content_block_names = null;
        /**
         * Preprocesses the parsed blocks.
         *
         * @param array $parsed_blocks Parsed blocks.
         * @param array $layout Layout.
         * @param array $styles Styles.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array
        {
        }
        /**
         * Preprocesses the parsed blocks with rendering context.
         *
         * @param array                  $parsed_blocks Parsed blocks.
         * @param array                  $layout Layout.
         * @param array                  $styles Styles.
         * @param Rendering_Context|null $rendering_context Rendering context.
         * @return array
         */
        public function preprocess_with_context(array $parsed_blocks, array $layout, array $styles, ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context = null): array
        {
        }
        /**
         * Extract and validate horizontal padding from a block's style attributes.
         *
         * Preset variable references (e.g. "var:preset|spacing|20") are resolved
         * to their pixel values using the variables map when provided.
         *
         * @param array $block The block to extract padding from.
         * @param array $variables_map Map of CSS variable names to resolved values.
         * @return array Padding with 'left' and 'right' keys, or empty array if invalid/absent.
         */
        private function get_block_horizontal_padding(array $block, array $variables_map = array()): array
        {
        }
        /**
         * Container block names that delegate root padding to their children
         * instead of receiving it themselves.
         */
        private const CONTAINER_BLOCKS = array('core/group', 'core/post-content');
        /**
         * Adds spacing to blocks: margin-top for vertical gaps, horizontal padding for
         * column gaps, and root padding for children of root-level containers.
         *
         * Root padding is distributed from the outer email wrapper to individual block
         * wrappers. Plain root-level containers (groups without post-content) delegate
         * padding to their children instead of taking it themselves, so alignfull
         * children can skip root padding and span the full email width.
         *
         * A container that wraps post-content and has its own horizontal padding is a
         * self-contained box: it takes the root padding as an inset itself, and its own
         * padding is suppressed on the box and distributed to descendants as container
         * padding (via a suppress-horizontal-padding flag). This lets full-width children
         * break out of the box, and keeps the two paddings nesting (e.g. 30px outer +
         * 24px own) instead of stacking on every block.
         *
         * @param array      $parsed_blocks Parsed blocks.
         * @param string     $gap Gap.
         * @param array|null $parent_block Parent block.
         * @param array      $root_padding Root horizontal padding with 'left' and 'right' keys.
         * @param bool       $apply_root_padding Whether this block should receive root padding (delegated by parent container).
         * @param array      $container_padding Container horizontal padding with 'left' and 'right' keys.
         * @param array      $variables_map Map of CSS variable names to resolved values for preset resolution.
         * @param string     $gap_padding_side Physical padding side for generated column gaps.
         * @return array
         */
        private function add_block_gaps(array $parsed_blocks, string $gap = '', $parent_block = null, array $root_padding = array(), bool $apply_root_padding = false, array $container_padding = array(), array $variables_map = array(), string $gap_padding_side = 'padding-left'): array
        {
        }
        /**
         * Returns the list of block names treated as "post content" for padding delegation.
         *
         * Filterable so that integrations can register custom post-content-like blocks
         * without modifying this file.
         *
         * @return string[]
         */
        private function get_post_content_block_names(): array
        {
        }
        /**
         * Checks whether a block contains a core/post-content descendant.
         *
         * Searches recursively through container blocks (groups) so that
         * deeply nested template structures like group → group → post-content
         * are handled correctly.
         *
         * @param array $block The block to check.
         * @return bool True if the block has a post-content descendant.
         */
        private function contains_post_content(array $block): bool
        {
        }
        /**
         * Checks whether a block explicitly sets zero horizontal padding.
         *
         * Explicit zero padding (0, 0px, 0em, etc.) signals that the block
         * intentionally wants edge-to-edge layout. Root padding should not
         * be added on top.
         *
         * Non-zero padding (e.g. 20px) is internal content spacing and does
         * not affect root padding — both can coexist independently.
         *
         * @param array $block The block to check.
         * @return bool True if the block explicitly sets zero horizontal padding.
         */
        private function has_zero_horizontal_padding(array $block): bool
        {
        }
        /**
         * Checks whether a block explicitly defines any horizontal padding.
         *
         * Containers with explicit padding (any value) manage their own
         * layout and should stop delegating root padding to their children.
         *
         * @param array $block The block to check.
         * @return bool True if the block defines horizontal padding.
         */
        private function has_explicit_horizontal_padding(array $block): bool
        {
        }
        /**
         * Checks whether a CSS value is explicitly zero.
         *
         * Matches '0', '0px', '0em', '0rem', '0%', etc.
         *
         * @param mixed $value The CSS value to check.
         * @return bool True if the value is explicitly zero.
         */
        private function is_zero_value($value): bool
        {
        }
        /**
         * Extracts and sanitizes root horizontal padding from theme styles.
         *
         * @param array $styles Theme styles.
         * @return array Root padding with 'left' and 'right' keys, or empty array if invalid.
         */
        private function get_root_padding(array $styles): array
        {
        }
        /**
         * Extracts the horizontal blockGap from a columns block.
         *
         * Only an explicitly defined horizontal gap (blockGap.left) is honored; we do
         * not fall back to the global block spacing, which is vertical-only in the
         * editor and would otherwise add a gap that widens the rendered email.
         *
         * @param array $columns_block The columns block.
         * @return string|null The horizontal gap value (e.g., "30px" or "var:preset|spacing|30") or null if not explicitly set.
         */
        private function get_columns_block_gap(array $columns_block): ?string
        {
        }
    }
    /**
     * This preprocessor is responsible for setting default typography values for blocks.
     */
    class Typography_Preprocessor implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor
    {
        /**
         * List of styles that should be copied from parent to children.
         *
         * @var string[]
         */
        private const TYPOGRAPHY_STYLES = array('color', 'font-size', 'text-decoration');
        /**
         * Injected settings controller
         *
         * @var Settings_Controller
         */
        private $settings_controller;
        /**
         * Typography_Preprocessor constructor.
         *
         * @param Settings_Controller $settings_controller Settings controller.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Settings_Controller $settings_controller)
        {
        }
        /**
         * Method to preprocess the content before rendering
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks of the email.
         * @param array{contentSize: string}                                                                                          $layout Layout of the email.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles of the email.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles): array
        {
        }
        /**
         * Copy typography styles from parent to children
         *
         * @param array $children List of children blocks.
         * @param array $parent_block  Parent block.
         * @return array
         */
        private function copy_typography_from_parent(array $children, array $parent_block): array
        {
        }
        /**
         * Preprocess parent block
         *
         * @param array $block Block to preprocess.
         * @return array
         */
        private function preprocess_parent(array $block): array
        {
        }
        /**
         * Filter styles to only include typography styles
         *
         * @param array $styles List of styles.
         * @return array
         */
        private function filterStyles(array $styles): array
        {
        }
        /**
         * Set default values from theme
         *
         * @param array $block Block to set defaults for.
         * @return array
         */
        private function set_defaults_from_theme(array $block): array
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer {
    /**
     * Interface Block_Renderer
     */
    interface Block_Renderer
    {
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string;
    }
    /**
     * Class Blocks_Parser
     */
    class Blocks_Parser extends \WP_Block_Parser
    {
        /**
         * List of parsed blocks
         *
         * @var \WP_Block_Parser_Block[]
         */
        public $output;
        /**
         * Parse the blocks from the document
         *
         * @param string $document Document to parse.
         * @return array[]
         */
        public function parse($document)
        {
        }
    }
    /**
     * Class Content_Renderer
     */
    class Content_Renderer
    {
        /**
         * Process manager
         *
         * @var Process_Manager
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Process_Manager $process_manager;
        /**
         * Theme controller
         *
         * @var Theme_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller;
        const CONTENT_STYLES_FILE = 'content.css';
        /**
         * WordPress Block Type Registry.
         *
         * @var WP_Block_Type_Registry
         */
        private \WP_Block_Type_Registry $block_type_registry;
        /**
         * Property to store the backup of the current template content.
         *
         * @var string|null
         */
        private $backup_template_content;
        /**
         * Property to store the backup of the current template ID.
         *
         * @var int|null
         */
        private $backup_template_id;
        /**
         * Property to store the backup of the current post.
         *
         * @var WP_Post|null
         */
        private $backup_post;
        /**
         * Property to store the backup of the current query.
         *
         * @var \WP_Query|null
         */
        private $backup_query;
        /**
         * Fallback renderer that is used when render_email_callback is not set for the rendered blockType.
         *
         * @var Fallback
         */
        private \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Fallback $fallback_renderer;
        /**
         * Logger instance.
         *
         * @var Email_Editor_Logger
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger;
        /**
         * Backup of the original core/post-content render callback.
         *
         * @var callable|null
         */
        private $backup_post_content_callback;
        /**
         * Post-content block's calculated width from the first preprocessing pass.
         *
         * When this is narrower than contentSize, it means root padding was applied
         * to a container above post-content. In that case, the second preprocessing
         * pass (user blocks) must skip root padding to prevent double application.
         * When equal to contentSize, the template delegates root padding and user
         * blocks should receive it directly.
         *
         * @var string|null
         */
        private ?string $post_content_width = null;
        /**
         * Container padding from the template group wrapping post-content.
         *
         * Stored during the first preprocessing pass and passed to user blocks
         * in the second pass so they receive the container padding per-block.
         *
         * @var array{left?: string, right?: string}
         */
        private array $container_padding = array();
        /**
         * CSS inliner
         *
         * @var Css_Inliner
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Css_Inliner $css_inliner;
        /**
         * Render-scoped context shared across all blocks in the current content render.
         *
         * @var Rendering_Context|null
         */
        private ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context = null;
        /**
         * Content_Renderer constructor.
         *
         * @param Process_Manager     $preprocess_manager Preprocess manager.
         * @param Css_Inliner         $css_inliner CSS inliner.
         * @param Theme_Controller    $theme_controller Theme controller.
         * @param Email_Editor_Logger $logger Logger instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Process_Manager $preprocess_manager, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Css_Inliner $css_inliner, \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller, \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger)
        {
        }
        /**
         * Typography support callbacks that turn font sizes into fluid clamp() values: core's, and the
         * Gutenberg plugin's, which replaces core's when the plugin is active.
         */
        private const TYPOGRAPHY_SUPPORT_CALLBACKS = array('wp_render_typography_support', 'gutenberg_render_typography_support');
        /**
         * Priorities of the typography support callbacks removed for email rendering, by callback name.
         *
         * @var array<string, int>
         */
        private array $removed_typography_support = array();
        /**
         * Initialize the content renderer
         *
         * @return void
         */
        private function initialize()
        {
        }
        /**
         * Set a rendering context resolved by the full email renderer.
         *
         * @param Rendering_Context $rendering_context Rendering context.
         * @return void
         */
        public function set_rendering_context(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): void
        {
        }
        /**
         * Get the current rendering context without creating a fallback context.
         *
         * @return Rendering_Context|null
         */
        public function get_current_rendering_context(): ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context
        {
        }
        /**
         * Restore a previously active rendering context.
         *
         * @param Rendering_Context|null $rendering_context Rendering context.
         * @return void
         */
        public function restore_rendering_context(?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): void
        {
        }
        /**
         * Render the content with inlined CSS styles.
         *
         * @param WP_Post           $post Post object.
         * @param WP_Block_Template $template Block template.
         * @return string Rendered HTML content with inlined styles.
         */
        public function render(\WP_Post $post, \WP_Block_Template $template): string
        {
        }
        /**
         * Render the content and collect CSS styles without inlining them.
         *
         * @since 10.7.0
         *
         * @param WP_Post           $post Post object.
         * @param WP_Block_Template $template Block template.
         * @return array{html: string, styles: string} Rendered HTML and collected CSS.
         */
        public function render_without_css_inline(\WP_Post $post, \WP_Block_Template $template): array
        {
        }
        /**
         * Get block parser class
         *
         * @return string
         */
        public function block_parser()
        {
        }
        /**
         * Preprocess parsed blocks.
         *
         * Called for both template blocks and post-content user blocks. The
         * Spacing_Preprocessor handles root padding distribution: container
         * blocks (groups wrapping post-content) are transparent, delegating
         * padding to their children so user blocks get individual padding.
         *
         * @param array $parsed_blocks Parsed blocks.
         * @return array
         */
        public function preprocess_parsed_blocks(array $parsed_blocks): array
        {
        }
        /**
         * Recursively find the post-content block's width in preprocessed blocks.
         *
         * @param array      $blocks Preprocessed blocks.
         * @param array|null $post_content_block_names Cached block names for recursion.
         * @return string|null The post-content block's width or null if not found.
         */
        private function find_post_content_width(array $blocks, ?array $post_content_block_names = null): ?string
        {
        }
        /**
         * Find the container padding from blocks with suppress-horizontal-padding flag.
         *
         * Searches the preprocessed template blocks for a container that wraps
         * post-content and had its horizontal padding distributed per-block.
         *
         * @param array $blocks Preprocessed blocks.
         * @return array{left?: string, right?: string} Container padding values, or empty array.
         */
        private function find_container_padding(array $blocks): array
        {
        }
        /**
         * Renders block
         * Translates block's HTML to HTML suitable for email clients. The method is intended as a callback for 'render_block' filter.
         *
         * @param string $block_content Block content.
         * @param array  $parsed_block Parsed block.
         * @return string
         */
        public function render_block(string $block_content, array $parsed_block): string
        {
        }
        /**
         * Wrap block output with horizontal padding (root + container).
         *
         * Root padding is distributed by the Spacing_Preprocessor from the outer
         * email container to individual blocks. Container padding comes from
         * template groups wrapping post-content. Both are combined into a single
         * CSS padding wrapper. This method applies padding uniformly to all blocks
         * regardless of whether they use Abstract_Block_Renderer or a custom
         * render_email_callback.
         *
         * @param string $content The rendered block content.
         * @param array  $email_attrs The email attributes from the parsed block.
         * @return string The content wrapped with horizontal padding, or unchanged if no padding.
         */
        private function add_root_horizontal_padding(string $content, array $email_attrs): string
        {
        }
        /**
         * Sum two CSS pixel padding values.
         *
         * @param string|null $value1 First padding value (e.g., '20px').
         * @param string|null $value2 Second padding value (e.g., '10px').
         * @return float The sum in pixels.
         */
        private function sum_padding_values(?string $value1, ?string $value2): float
        {
        }
        /**
         * Set template globals
         *
         * Supports synthetic posts (`ID === 0`, no DB record): the globals are
         * populated from the post object itself without running a query.
         *
         * @param WP_Post           $email_post Post object.
         * @param WP_Block_Template $template Block template.
         * @return void
         */
        private function set_template_globals(\WP_Post $email_post, \WP_Block_Template $template)
        {
        }
        /**
         * As we use default WordPress filters, we need to remove them after email rendering
         * so that we don't interfere with possible post rendering that might happen later.
         */
        private function reset(): void
        {
        }
        /**
         * Get the current rendering context, lazily creating one for direct render_block() usage.
         *
         * @return Rendering_Context
         */
        private function get_rendering_context(): \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context
        {
        }
        /**
         * Create a rendering context from filtered email context.
         *
         * @param string|null            $language Optional email language.
         * @param WP_Post|null           $post Optional email post.
         * @param WP_Block_Template|null $template Optional block template.
         * @return Rendering_Context
         */
        public function create_rendering_context(?string $language = null, ?\WP_Post $post = null, ?\WP_Block_Template $template = null): \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context
        {
        }
        /**
         * Collects CSS for the rendered content without inlining it.
         *
         * @param WP_Post                $post Post object.
         * @param WP_Block_Template|null $template Block template.
         * @return string The collected CSS string (without <style> wrapper).
         */
        private function collect_styles(\WP_Post $post, $template = null): string
        {
        }
    }
    /**
     * Converts WordPress :where() selectors to selectors supported by the CSS inliner.
     *
     * @internal
     * @since 2.20.0
     */
    class Css_Selector_Normalizer
    {
        /**
         * Selector part that keeps link rules off the buttons the email renderers output.
         *
         * WordPress link rules skip buttons with `:not(.wp-element-button)`. Email buttons carry these classes instead.
         */
        private const EMAIL_BUTTON_EXCLUSIONS = ':not(.button-link):not(.product-button-link)';
        /**
         * Pattern for a quoted string, without backtracking so long values such as data URLs can't exhaust PCRE.
         */
        private const STRING_PATTERN = <<<'REGEX'
        "[^"\\]*+(?:\\.[^"\\]*+)*+"|'[^'\\]*+(?:\\.[^'\\]*+)*+'
        REGEX;
        /**
         * Pattern for text whose characters are not selector syntax: a quoted string, a comment or an escaped character.
         */
        private const LITERAL_PATTERN = self::STRING_PATTERN . '|/\*.*?\*/|\\\\.';
        /**
         * Normalize rule selectors without changing declarations or at-rule conditions.
         *
         * @since 2.20.0
         * @param string $css Collected stylesheet.
         * @return string
         */
        public static function normalize(string $css): string
        {
        }
        /**
         * Normalize the selector list before a declaration block.
         *
         * @param string $prelude Rule selector or at-rule condition.
         * @return string
         */
        private static function normalize_rule(string $prelude): string
        {
        }
        /**
         * Expand selector lists inside :where(), including nested functions.
         *
         * @param string $selector Rule selector.
         * @return string[]
         */
        private static function expand_where(string $selector): array
        {
        }
        /**
         * Check that each `:where()` argument means the same as plain text after the given prefix.
         *
         * An argument with a combinator, such as `.a .b`, would match other elements, and so would a type selector joined to the prefix.
         *
         * @param string   $prefix Selector text before `:where()`, without comments and strings.
         * @param string[] $parts  The `:where()` arguments.
         * @return bool
         */
        private static function can_follow(string $prefix, array $parts): bool
        {
        }
        /**
         * Split a selector list while keeping commas inside functions and strings.
         *
         * @param string $selector Selector list.
         * @return string[]
         */
        private static function split_selectors(string $selector): array
        {
        }
    }
    /**
     * Resolves WordPress preset variable references to their actual values.
     *
     * Block attributes store spacing values as preset references like
     * "var:preset|spacing|20". This class provides shared methods to:
     * - Convert these references to CSS variable names (--wp--preset--spacing--20)
     * - Resolve them to pixel values (e.g. "20px") using a variables map
     * - Convert them to CSS var() syntax for stylesheet use
     *
     * Used by Content_Renderer, Spacing_Preprocessor, and Blocks_Width_Preprocessor
     * to avoid duplicating the same resolution logic.
     */
    class Preset_Variable_Resolver
    {
        /**
         * Convert a preset variable reference to its CSS variable name.
         *
         * Transforms "var:preset|spacing|20" to "--wp--preset--spacing--20".
         *
         * @param string $value The preset reference string.
         * @return string The CSS variable name.
         */
        private static function to_css_variable_name(string $value): string
        {
        }
        /**
         * Check if a value is a preset variable reference.
         *
         * @param string $value The CSS value to check.
         * @return bool True if the value starts with "var:preset|".
         */
        public static function is_preset_reference(string $value): bool
        {
        }
        /**
         * Resolve a preset variable reference to its actual value.
         *
         * Converts "var:preset|spacing|20" to the resolved pixel value (e.g. "20px")
         * using the provided variables map. Returns the original value if not a preset
         * reference or if the variable is not found in the map.
         *
         * @param string $value The CSS value, possibly a preset reference.
         * @param array  $variables_map Map of CSS variable names to resolved values.
         * @return string The resolved value or the original value.
         */
        public static function resolve(string $value, array $variables_map): string
        {
        }
        /**
         * Convert a preset variable reference to CSS var() syntax.
         *
         * Transforms "var:preset|spacing|20" to "var(--wp--preset--spacing--20)".
         * Returns the original value if not a preset reference.
         *
         * @param string $value The CSS value, possibly a preset reference.
         * @return string The CSS var() expression or the original value.
         */
        public static function to_css_var(string $value): string
        {
        }
    }
    /**
     * Class Process_Manager
     */
    class Process_Manager
    {
        /**
         * List of preprocessors
         *
         * @var Preprocessor[]
         */
        private $preprocessors = array();
        /**
         * List of postprocessors
         *
         * @var Postprocessor[]
         */
        private $postprocessors = array();
        /**
         * Process_Manager constructor.
         *
         * @param Cleanup_Preprocessor       $cleanup_preprocessor Cleanup preprocessor.
         * @param Blocks_Width_Preprocessor  $blocks_width_preprocessor Blocks width preprocessor.
         * @param Typography_Preprocessor    $typography_preprocessor Typography preprocessor.
         * @param Spacing_Preprocessor       $spacing_preprocessor Spacing preprocessor.
         * @param Quote_Preprocessor         $quote_preprocessor Quote preprocessor.
         * @param Highlighting_Postprocessor $highlighting_postprocessor Highlighting postprocessor.
         * @param Variables_Postprocessor    $variables_postprocessor Variables postprocessor.
         * @param Border_Style_Postprocessor $border_style_postprocessor Border style postprocessor.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Cleanup_Preprocessor $cleanup_preprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Blocks_Width_Preprocessor $blocks_width_preprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Typography_Preprocessor $typography_preprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Spacing_Preprocessor $spacing_preprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Quote_Preprocessor $quote_preprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Highlighting_Postprocessor $highlighting_postprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Variables_Postprocessor $variables_postprocessor, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Border_Style_Postprocessor $border_style_postprocessor)
        {
        }
        /**
         * Method to preprocess blocks
         *
         * @param array                                                                                                               $parsed_blocks Parsed blocks.
         * @param array{contentSize: string, wideSize?: string, allowEditing?: bool, allowCustomContentAndWideSize?: bool}            $layout Layout.
         * @param array{spacing: array{padding: array{bottom: string, left?: string, right?: string, top: string}, blockGap: string}} $styles Styles.
         * @param Rendering_Context|null                                                                                              $rendering_context Rendering context.
         * @return array
         */
        public function preprocess(array $parsed_blocks, array $layout, array $styles, ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context = null): array
        {
        }
        /**
         * Method to postprocess the content
         *
         * @param string $html HTML content.
         * @return string
         */
        public function postprocess(string $html): string
        {
        }
        /**
         * Register preprocessor
         *
         * @param Preprocessor $preprocessor Preprocessor.
         */
        public function register_preprocessor(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Preprocessors\Preprocessor $preprocessor): void
        {
        }
        /**
         * Register postprocessor
         *
         * @param Postprocessor $postprocessor Postprocessor.
         */
        public function register_postprocessor(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Postprocessors\Postprocessor $postprocessor): void
        {
        }
    }
    /**
     * Class Rendering_Context
     */
    class Rendering_Context
    {
        /**
         * Instance of the WP Theme.
         *
         * @var WP_Theme_JSON
         */
        private \WP_Theme_JSON $theme_json;
        /**
         * Email-specific context data.
         *
         * This array contains email-specific information that can be used during rendering,
         * such as:
         * - 'user_id': The ID of the user receiving the email
         * - 'recipient_email': The recipient's email address
         * - Additional context can be added by extensions using the generic get() method
         *
         * @var array<string, mixed>
         */
        private array $email_context;
        /**
         * Email language used for deterministic direction fallback.
         *
         * @var string|null
         */
        private ?string $language;
        /**
         * Rendering_Context constructor.
         *
         * @param WP_Theme_JSON        $theme_json Theme Json used in the email.
         * @param array<string, mixed> $email_context Email-specific context data.
         * @param string|null          $language Email language.
         */
        public function __construct(\WP_Theme_JSON $theme_json, array $email_context = array(), ?string $language = null)
        {
        }
        /**
         * Returns WP_Theme_JSON instance that should be used during the email rendering.
         *
         * @return WP_Theme_JSON
         */
        public function get_theme_json(): \WP_Theme_JSON
        {
        }
        /**
         * Get the email theme styles.
         *
         * @return array{
         *   spacing: array{
         *     blockGap: string,
         *     padding: array{bottom: string, left: string, right: string, top: string}
         *   },
         *   color: array{
         *     background: string,
         *     text: string
         *   },
         *   typography: array{
         *     fontFamily: string
         *   }
         * }
         */
        public function get_theme_styles(): array
        {
        }
        /**
         * Get settings from the theme.
         *
         * @return array
         */
        public function get_theme_settings()
        {
        }
        /**
         * Returns the width of the layout without padding.
         *
         * @return string
         */
        public function get_layout_width_without_padding(): string
        {
        }
        /**
         * Translate a color slug to the color the palette gives it.
         *
         * A slug can be missing from the palette because the post was written under a different theme,
         * or came from a palette the email does not carry. {@see Styles_Helper::resolve_color_from_palette()}.
         *
         * @param string $color_slug Color slug, or a literal color.
         * @return string The color value, or an empty string for a slug the palette does not define.
         */
        public function translate_slug_to_color(string $color_slug): string
        {
        }
        /**
         * Get the email-specific context data.
         *
         * @return array<string, mixed>
         */
        public function get_email_context(): array
        {
        }
        /**
         * Get the email language.
         *
         * @return string|null
         */
        public function get_language(): ?string
        {
        }
        /**
         * Get the user ID from the email context.
         *
         * @return int|null The user ID if available, null otherwise.
         */
        public function get_user_id(): ?int
        {
        }
        /**
         * Get the recipient email address from the email context.
         *
         * @return string|null The email address if available, null otherwise.
         */
        public function get_recipient_email(): ?string
        {
        }
        /**
         * Get a specific value from the email context.
         *
         * This method allows extensions to access custom context data that may be
         * specific to their implementation (e.g., order IDs, email types, etc.).
         *
         * @param string $key The context key.
         * @param mixed  $default_value Default value if key is not found.
         * @return mixed The context value or default.
         */
        public function get(string $key, $default_value = null)
        {
        }
        /**
         * Whether this render should use right-to-left direction.
         *
         * @return bool
         */
        public function is_rtl(): bool
        {
        }
        /**
         * Get the HTML/CSS text direction.
         *
         * @return string
         */
        public function get_text_direction(): string
        {
        }
        /**
         * Get the default physical text alignment for this render.
         *
         * @return string
         */
        public function get_default_text_align(): string
        {
        }
        /**
         * Get the physical start side.
         *
         * @return string
         */
        public function get_start_side(): string
        {
        }
        /**
         * Get the physical end side.
         *
         * @return string
         */
        public function get_end_side(): string
        {
        }
        /**
         * Sanitize a text alignment value.
         *
         * @param mixed $alignment Alignment candidate.
         * @return string|null
         */
        public function sanitize_text_align($alignment): ?string
        {
        }
        /**
         * Resolve a text alignment value with direction-aware default.
         *
         * @param mixed $alignment Alignment candidate.
         * @return string
         */
        public function resolve_text_align($alignment): string
        {
        }
        /**
         * Get the primary language subtag from a locale/language value.
         *
         * @param string|null $language Language or locale.
         * @return string|null
         */
        private function get_primary_language_subtag(?string $language): ?string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Renderer {
    /**
     * Exception thrown when HTML to text conversion fails
     */
    class Html2Text_Exception extends \Exception
    {
        /**
         * Additional information about the error
         *
         * @var string
         */
        private string $more_info;
        /**
         * Constructor
         *
         * @param string $message Error message.
         * @param string $more_info Additional error information.
         */
        public function __construct(string $message = '', string $more_info = '')
        {
        }
        /**
         * Returns additional error information
         *
         * @return string Additional error information.
         */
        public function get_more_info(): string
        {
        }
    }
    /**
     * Converts HTML into plain text format suitable for email display
     *
     * Features:
     * - Maintains links with href copied over
     * - Information in the <head> is lost
     * - Handles various HTML elements appropriately for text conversion
     */
    class Html2Text
    {
        /**
         * Attribute for elements drawn as a horizontal rule without an <hr> (email clients style <hr> poorly).
         * The plain text shows them like an <hr>. An attribute, not a class, so a block’s custom class can’t match it.
         */
        public const HR_ATTRIBUTE = 'data-email-separator';
        /**
         * Default options for HTML to text conversion
         *
         * @return array<string, bool|string> Default options array.
         */
        public static function default_options(): array
        {
        }
        /**
         * Converts HTML into plain text format
         *
         * @param string                             $html    The input HTML.
         * @param boolean|array<string, bool|string> $options Conversion options.
         * @return string The HTML converted to text.
         * @throws Html2Text_Exception|\InvalidArgumentException If the HTML could not be loaded or invalid options are provided.
         */
        public static function convert(string $html, $options = array()): string
        {
        }
        /**
         * Unify newlines
         *
         * Converts \r\n to \n, and \r to \n. This means that all newlines
         * (Unix, Windows, Mac) all become \ns.
         *
         * @param string $text Text with any number of \r, \r\n and \n combinations.
         * @return string The fixed text.
         */
        public static function fix_newlines(string $text): string
        {
        }
        /**
         * Get non-breaking space character codes
         *
         * @return array<string> Array of nbsp codes.
         */
        public static function nbsp_codes(): array
        {
        }
        /**
         * Get zero-width non-joiner character codes
         *
         * @return array<string> Array of zwnj codes.
         */
        public static function zwnj_codes(): array
        {
        }
        /**
         * Remove leading or trailing spaces and excess empty lines from provided multiline text
         *
         * @param string $text Multiline text with any number of leading or trailing spaces or excess lines.
         * @return string The fixed text.
         */
        public static function process_whitespace_newlines(string $text): string
        {
        }
        /**
         * Can we guess that this HTML is generated by Microsoft Office?
         *
         * @param string $html The HTML content.
         * @return bool True if this appears to be an Office document.
         */
        public static function is_office_document(string $html): bool
        {
        }
        /**
         * Check if text is whitespace
         *
         * @param string $text The text to check.
         * @return bool True if the text is whitespace.
         */
        public static function is_whitespace(string $text): bool
        {
        }
        /**
         * Parse HTML into a DOMDocument
         *
         * @param string                     $html    The input HTML.
         * @param array<string, bool|string> $options Parsing options.
         * @return \DOMDocument The parsed document tree.
         * @throws Html2Text_Exception If the HTML could not be loaded.
         */
        private static function get_document(string $html, array $options): \DOMDocument
        {
        }
        /**
         * Replace any special characters with simple text versions
         *
         * This prevents output issues:
         * - Convert non-breaking spaces to regular spaces; and
         * - Convert zero-width non-joiners to '' (nothing).
         *
         * This is to match our goal of rendering documents as they would be rendered
         * by a browser.
         *
         * @param string $text The text to process.
         * @return string The processed text.
         */
        private static function render_text(string $text): string
        {
        }
        /**
         * Get the next child name
         *
         * @param \DOMNode|null $node The node to check.
         * @return string|null The next child name.
         */
        private static function next_child_name(?\DOMNode $node): ?string
        {
        }
        /**
         * Iterate over a DOM node and convert to text
         *
         * @param \DOMNode                   $node                The DOM node.
         * @param string|null                $prev_name           Previous node name.
         * @param bool                       $in_pre              Whether we're in a pre block.
         * @param bool                       $is_office_document  Whether this is an Office document.
         * @param array<string, bool|string> $options             Conversion options.
         * @return string The converted text.
         */
        private static function iterate_over_node(\DOMNode $node, ?string $prev_name, bool $in_pre, bool $is_office_document, array $options): string
        {
        }
    }
    /**
     * Class Renderer
     */
    class Renderer
    {
        /**
         * Theme controller
         *
         * @var Theme_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller;
        /**
         * Content renderer
         *
         * @var Content_Renderer
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Content_Renderer $content_renderer;
        /**
         * Templates
         *
         * @var Templates
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates $templates;
        /**
         * Css inliner
         *
         * @var Css_Inliner
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Css_Inliner $css_inliner;
        /**
         * Process manager
         *
         * @var Process_Manager
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Process_Manager $process_manager;
        /**
         * Map of placeholders to full HTML comment tags for restoration.
         *
         * @var array
         */
        private array $personalization_tag_placeholders = array();
        const TEMPLATE_FILE = 'template-canvas.php';
        const TEMPLATE_STYLES_FILE = 'template-canvas.css';
        /**
         * Renderer constructor.
         *
         * @param Content_Renderer              $content_renderer Content renderer.
         * @param Templates                     $templates Templates.
         * @param Css_Inliner                   $css_inliner CSS Inliner.
         * @param Theme_Controller              $theme_controller Theme controller.
         * @param Personalization_Tags_Registry $personalization_tags_registry Personalization tags registry. No longer used.
         * @param Process_Manager               $process_manager Process manager.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Content_Renderer $content_renderer, \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates $templates, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Css_Inliner $css_inliner, \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller, \Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $personalization_tags_registry, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Process_Manager $process_manager)
        {
        }
        /**
         * Renders the email template
         *
         * To render block markup that has no backing post (e.g. file-based
         * templates), use {@see self::render_from_content()} instead.
         *
         * @param \WP_Post $post Post object.
         * @param string   $subject Email subject.
         * @param string   $pre_header An email preheader or preview text is the short snippet of text that follows the subject line in an inbox. See https://kb.mailpoet.com/article/418-preview-text.
         * @param string   $language Email language.
         * @param string   $meta_robots Optional string. Can be left empty for sending, but you can provide a value (e.g. noindex, nofollow) when you want to display email html in a browser.
         * @param string   $template_slug Optional block template slug used for cases when email doesn't have associated template.
         * @return array
         */
        public function render(\WP_Post $post, string $subject, string $pre_header, string $language, string $meta_robots = '', string $template_slug = ''): array
        {
        }
        /**
         * Renders block markup that has no backing post.
         *
         * Use this for content that only exists outside the database. A synthetic
         * post (ID 0) is built internally, and because there is no post to carry
         * a template association, the block template slug must always be provided.
         *
         * @param string $content       Block HTML markup to render.
         * @param string $template_slug Block template slug to render the content with.
         * @param string $subject Email subject.
         * @param string $pre_header An email preheader or preview text is the short snippet of text that follows the subject line in an inbox. See https://kb.mailpoet.com/article/418-preview-text.
         * @param string $language Email language.
         * @param string $meta_robots Optional string. Can be left empty for sending, but you can provide a value (e.g. noindex, nofollow) when you want to display email html in a browser.
         * @return array
         *
         * @since 2.16.0
         */
        public function render_from_content(string $content, string $template_slug, string $subject, string $pre_header, string $language = 'en', string $meta_robots = ''): array
        {
        }
        /**
         * Inlines CSS styles into the HTML
         *
         * @param string $template HTML template.
         * @return string
         */
        private function inline_css_styles($template)
        {
        }
        /**
         * Apply document-level language and direction attributes after CSS inlining.
         *
         * @param string            $template HTML template.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function apply_html_attributes(string $template, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the text version of the email template.
         *
         * @param string $template HTML template.
         * @return string
         */
        private function render_text_version($template)
        {
        }
        /**
         * Preserves personalization tags by replacing them with unique placeholders (not inside comments).
         *
         * @param string $template HTML template.
         * @return string
         */
        private function preserve_personalization_tags(string $template): string
        {
        }
        /**
         * Restores personalization tags from placeholders
         *
         * @param string $text Text content.
         * @return string
         */
        private function restore_personalization_tags(string $text): string
        {
        }
    }
    interface Css_Inliner
    {
        /**
         * Builds a new instance from the given HTML.
         *
         * @param string $unprocessed_html raw HTML, must be UTF-encoded, must not be empty.
         *
         * @return static
         */
        public function from_html(string $unprocessed_html): self;
        /**
         * Inlines the given CSS into the existing HTML.
         *
         * @param string $css the CSS to inline, must be UTF-8-encoded.
         *
         * @return $this
         */
        public function inline_css(string $css = ''): self;
        /**
         * Renders the normalized and processed HTML.
         *
         * @return string
         */
        public function render(): string;
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine\Templates {
    /**
     * The class represents a template
     */
    class Template
    {
        /**
         * Plugin uri used in the template name.
         *
         * @var string $plugin_uri
         */
        private string $plugin_uri;
        /**
         * The template slug used in the template name.
         *
         * @var string $slug
         */
        private string $slug;
        /**
         * The template name used for block template registration.
         *
         * @var string $name
         */
        private string $name;
        /**
         * The template title.
         *
         * @var string $title
         */
        private string $title;
        /**
         * The template description.
         *
         * @var string $description
         */
        private string $description;
        /**
         * The template content.
         *
         * @var string $content
         */
        private string $content;
        /**
         * The list of supported post types.
         *
         * @var string[]
         */
        private array $post_types;
        /**
         * Constructor of the class.
         *
         * @param string   $plugin_uri The plugin uri.
         * @param string   $slug The template slug.
         * @param string   $title The template title.
         * @param string   $description The template description.
         * @param string   $content The template content.
         * @param string[] $post_types The list of post types supported by the template.
         */
        public function __construct(string $plugin_uri, string $slug, string $title, string $description, string $content, array $post_types = array())
        {
        }
        /**
         * Get the plugin uri.
         *
         * @return string
         */
        public function get_pluginuri(): string
        {
        }
        /**
         * Get the template slug.
         *
         * @return string
         */
        public function get_slug(): string
        {
        }
        /**
         * Get the template name composed from the plugin_uri and the slug.
         *
         * @return string
         */
        public function get_name(): string
        {
        }
        /**
         * Get the template title.
         *
         * @return string
         */
        public function get_title(): string
        {
        }
        /**
         * Get the template description.
         *
         * @return string
         */
        public function get_description(): string
        {
        }
        /**
         * Get the template content.
         *
         * @return string
         */
        public function get_content(): string
        {
        }
        /**
         * Get the list of supported post types.
         *
         * @return string[]
         */
        public function get_post_types(): array
        {
        }
    }
    /**
     * Registry for email templates.
     */
    class Templates_Registry
    {
        /**
         * List of registered templates.
         *
         * @var Template[]
         */
        private $templates = array();
        /**
         * Initialize the template registry.
         * This method should be called only once.
         *
         * @return void
         */
        public function initialize(): void
        {
        }
        /**
         * Register a template instance in the registry.
         *
         * @param Template $template The template to register.
         * @return void
         */
        public function register(\Automattic\WooCommerce\EmailEditor\Engine\Templates\Template $template): void
        {
        }
        /**
         * Retrieve a template by its name.
         * Example: get_by_name( 'woocommerce//email-general' ) will return the instance of Template with identical name.
         *
         * @param string $name The name of the template.
         * @return Template|null The template object or null if not found.
         */
        public function get_by_name(string $name): ?\Automattic\WooCommerce\EmailEditor\Engine\Templates\Template
        {
        }
        /**
         * Retrieve a template by its slug.
         * Example: get_by_slug( 'email-general' ) will return the instance of Template with identical slug.
         *
         * @param string $slug The slug of the template.
         * @return Template|null The template object or null if not found.
         */
        public function get_by_slug(string $slug): ?\Automattic\WooCommerce\EmailEditor\Engine\Templates\Template
        {
        }
        /**
         * Retrieve all registered templates.
         *
         * @return array List of all registered templates.
         */
        public function get_all()
        {
        }
    }
    /**
     * Templates class.
     */
    class Templates
    {
        /**
         * The plugin slug.
         *
         * @var string $plugin_slug
         */
        private string $template_prefix = 'woocommerce';
        /**
         * The post type.
         *
         * @var string[] $post_type
         */
        private array $post_types = array();
        /**
         * The template directory.
         *
         * @var string $template_directory
         */
        private string $template_directory = __DIR__ . DIRECTORY_SEPARATOR;
        /**
         * The templates registry.
         *
         * @var Templates_Registry $templates_registry
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates_Registry $templates_registry;
        /**
         * Constructor of the class.
         *
         * @param Templates_Registry $templates_registry The templates registry.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates_Registry $templates_registry)
        {
        }
        /**
         * Initializes the class.
         *
         * @param string[] $post_types The list of post types registered for usage with email editor.
         */
        public function initialize(array $post_types): void
        {
        }
        /**
         * Get a block template by ID.
         *
         * @param string $template_slug The template slug.
         * @return WP_Block_Template|null
         */
        public function get_block_template($template_slug)
        {
        }
        /**
         * Register the templates via register_block_template
         *
         * @param Templates_Registry $templates_registry The templates registry.
         */
        public function register_templates(\Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates_Registry $templates_registry): \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates_Registry
        {
        }
        /**
         * Register post_types property to the templates rest api response.
         *
         * There is a PR that adds the property into the core https://github.com/WordPress/wordpress-develop/pull/7530
         * Until it is merged, we need to add it manually.
         */
        public function register_post_types_to_api(): void
        {
        }
        /**
         * This is a callback function for adding post_types property to templates rest api response.
         *
         * @param array $response_object The rest API response object.
         * @return array
         */
        public function get_post_types($response_object): array
        {
        }
        /**
         * This is need to enable saving post – template association.
         * When a theme doesn't support block_templates feature the association is not saved, because templates registered via register_block_template are not added to the list of available templates.
         * https://github.com/WordPress/wordpress-develop/blob/cdc2f255acce57372b849d6278c4156e1056c749/src/wp-includes/class-wp-theme.php#L1355
         *
         * This function ensures that the email templates are in the list which is used for checking if the template can be saved in the association.
         * See https://github.com/WordPress/wordpress-develop/blob/cdc2f255acce57372b849d6278c4156e1056c749/src/wp-includes/rest-api/endpoints/class-wp-rest-posts-controller.php#L1595-L1599
         *
         * @param array    $templates The templates.
         * @param string   $theme The theme.
         * @param \WP_Post $post The post.
         * @param string   $post_type The post type.
         * @return array
         */
        public function add_theme_templates($templates, $theme, $post, $post_type)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Engine {
    /**
     * Class responsible for managing email editor assets.
     */
    class Assets_Manager
    {
        /**
         * Settings controller instance.
         *
         * @var Settings_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Settings_Controller $settings_controller;
        /**
         * Theme controller instance.
         *
         * @var Theme_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller;
        /**
         * User theme instance.
         *
         * @var User_Theme
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\User_Theme $user_theme;
        /**
         * Email editor assets path.
         *
         * @var string
         */
        private string $assets_path = '';
        /**
         * Email editor assets URL.
         *
         * @var string
         */
        private string $assets_url = '';
        /**
         * Logger instance.
         *
         * @var Email_Editor_Logger
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger;
        /**
         * Whether the email editor HTML has been rendered.
         *
         * @var bool
         */
        private bool $editor_html_rendered = false;
        /**
         * Assets Manager constructor with all dependencies.
         *
         * @param Settings_Controller $settings_controller Settings controller instance.
         * @param Theme_Controller    $theme_controller Theme controller instance.
         * @param User_Theme          $user_theme User theme instance.
         * @param Email_Editor_Logger $logger Email editor logger instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Settings_Controller $settings_controller, \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller, \Automattic\WooCommerce\EmailEditor\Engine\User_Theme $user_theme, \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger)
        {
        }
        /**
         * Sets the path for the email editor assets.
         *
         * @param string $assets_path The path to the email editor assets directory.
         * @return void
         */
        public function set_assets_path(string $assets_path): void
        {
        }
        /**
         *  Sets the URL for the email editor assets.
         *
         * @param string $assets_url The URL to the email editor assets directory.
         * @return void
         */
        public function set_assets_url(string $assets_url): void
        {
        }
        /**
         * Initialize the assets manager.
         */
        public function initialize(): void
        {
        }
        /**
         * Enqueue admin styles that are needed by the email editor.
         */
        public function enqueue_admin_styles(): void
        {
        }
        /**
         * Render the email editor's required HTML and admin header.
         *
         * Renders at most once per instance; repeated calls are no-ops.
         *
         * @param string $element_id Optional. The ID of the main container element. Default is 'woocommerce-email-editor'.
         */
        public function render_email_editor_html(string $element_id = 'woocommerce-email-editor'): void
        {
        }
        /**
         * Load editor assets.
         *
         * @param \WP_Post|\WP_Block_Template $edited_item The edited post or template.
         * @param string                      $script_name The name of the registered script.
         */
        public function load_editor_assets($edited_item, string $script_name): void
        {
        }
        /**
         * Preload REST API data for the email editor.
         *
         * @param int|string $post_id  The post ID.
         * @param string     $post_type The post type.
         */
        private function preload_rest_api_data($post_id, string $post_type): void
        {
        }
    }
    /**
     * This class is responsible checking the dependencies of the email editor.
     */
    class Dependency_Check
    {
        /**
         * Minimum WordPress version required for the email editor.
         */
        public const MIN_WP_VERSION = '6.7';
        /**
         * Checks if all dependencies are met.
         */
        public function are_dependencies_met(): bool
        {
        }
        /**
         * Checks if the WordPress version is supported.
         */
        private function is_wp_version_compatible(): bool
        {
        }
    }
    /**
     * Class for email API controller.
     */
    class Email_Api_Controller
    {
        /**
         * Personalization tags registry to get all personalization tags.
         *
         * @var Personalization_Tags_Registry
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $personalization_tags_registry;
        /**
         * Email_Api_Controller constructor with all dependencies.
         *
         * @param Personalization_Tags_Registry $personalization_tags_registry Personalization tags registry.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $personalization_tags_registry)
        {
        }
        /**
         * Returns email specific data.
         *
         * @return array - Email specific data such styles.
         */
        public function get_email_data(): array
        {
        }
        /**
         * Update Email specific data we store.
         *
         * @param array   $data - Email specific data.
         * @param WP_Post $email_post - Email post object.
         */
        public function save_email_data(array $data, \WP_Post $email_post): void
        {
        }
        /**
         * Sends preview email.
         *
         * @param WP_REST_Request $request Route request parameters.
         * @return WP_REST_Response
         * @phpstan-param WP_REST_Request<array{_locale: string, email: string, postId: int}> $request
         */
        public function send_preview_email_data(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Returns all registered personalization tags.
         * We need to keep this endpoint for backward compatibility for older JS clients.
         * We might consider removing it in the future (perhaps in late 2026).
         *
         * @deprecated Use get_personalization_tags_collection instead.
         * @return WP_REST_Response
         */
        public function get_personalization_tags(): \WP_REST_Response
        {
        }
        /**
         * Returns all registered personalization tags as a collection.
         * This endpoint follows WordPress REST API conventions by returning
         * the array directly instead of wrapping it in a response object.
         *
         * @param WP_REST_Request $request The REST request object.
         * @return WP_REST_Response
         * @phpstan-param WP_REST_Request<array<string, mixed>> $request
         */
        public function get_personalization_tags_collection(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Returns the schema for email data.
         *
         * @return array
         */
        public function get_email_data_schema(): array
        {
        }
    }
    /**
     * Email editor class.
     *
     * @phpstan-type EmailPostType array{name: string, args: array, meta: array{key: string, args: array}[]}
     * See register_post_type for details about EmailPostType args.
     */
    class Email_Editor
    {
        public const WOOCOMMERCE_EMAIL_META_THEME_TYPE = 'woocommerce_email_theme';
        /**
         * Script module providing the JavaScript parts of the email editor's entity actions (WordPress 7.2+).
         * Integrations can pass it to wp_register_entity_actions() and add their parts with the
         * `woocommerce_email_editor_entity_actions` JavaScript filter.
         */
        public const ENTITY_ACTIONS_SCRIPT_MODULE_ID = '@woocommerce/email-editor/entity-actions';
        /**
         * Property for the email API controller.
         *
         * @var Email_Api_Controller Email API controller.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Email_Api_Controller $email_api_controller;
        /**
         * Property for the templates.
         *
         * @var Templates Templates.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates $templates;
        /**
         * Property for the patterns.
         *
         * @var Patterns Patterns.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Patterns\Patterns $patterns;
        /**
         * Property for the send preview email controller.
         *
         * @var Send_Preview_Email Send Preview controller.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Send_Preview_Email $send_preview_email;
        /**
         * Property for Personalization_Tags_Controller that allows initializing personalization tags.
         *
         * @var Personalization_Tags_Registry Personalization tags registry.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $personalization_tags_registry;
        /**
         * Property for the logger.
         *
         * @var Email_Editor_Logger Logger instance.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger;
        /**
         * Property for Assets Manager that should be initialized.
         *
         * @var Assets_Manager Assets manager instance.
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Assets_Manager $assets_manager;
        /**
         * Constructor.
         *
         * @param Email_Api_Controller          $email_api_controller Email API controller.
         * @param Templates                     $templates Templates.
         * @param Patterns                      $patterns Patterns.
         * @param Send_Preview_Email            $send_preview_email Preview email controller.
         * @param Personalization_Tags_Registry $personalization_tags_controller Personalization tags registry that allows initializing personalization tags.
         * @param Email_Editor_Logger           $logger Logger instance.
         * @param Assets_Manager                $assets_manager Assets manager instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Email_Api_Controller $email_api_controller, \Automattic\WooCommerce\EmailEditor\Engine\Templates\Templates $templates, \Automattic\WooCommerce\EmailEditor\Engine\Patterns\Patterns $patterns, \Automattic\WooCommerce\EmailEditor\Engine\Send_Preview_Email $send_preview_email, \Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $personalization_tags_controller, \Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger, \Automattic\WooCommerce\EmailEditor\Engine\Assets_Manager $assets_manager)
        {
        }
        /**
         * Initialize the email editor.
         *
         * @return void
         */
        public function initialize(): void
        {
        }
        /**
         * Register block templates.
         *
         * @return void
         */
        private function register_block_templates(): void
        {
        }
        /**
         * Register block patterns.
         *
         * @return void
         */
        private function register_block_patterns(): void
        {
        }
        /**
         * Register all custom post types that should be edited via the email editor
         * The post types are added via woocommerce_email_editor_post_types filter.
         *
         * @return void
         */
        private function register_email_post_types(): void
        {
        }
        /**
         * From WordPress 7.2 the editor reads post actions from a server-side registry,
         * so register the script module of the email editor's actions and the actions themselves there.
         *
         * @return void
         */
        private function register_entity_actions_script_module(): void
        {
        }
        /**
         * Replace core's "Trash" action of the email post types that opt in with the email editor's own,
         * which can permanently delete the email (see the `woocommerce_email_editor_trash_modal_should_permanently_delete` JS filter).
         * The label is replaced by the script module.
         *
         * @return void
         */
        public function register_entity_actions(): void
        {
        }
        /**
         * Register all personalization tags registered via
         * the woocommerce_email_editor_register_personalization_tags filter.
         *
         * @return void
         */
        private function register_personalization_tags(): void
        {
        }
        /**
         * Returns the email post types.
         *
         * @return array
         * @phpstan-return EmailPostType[]
         */
        private static function get_post_types(): array
        {
        }
        /**
         * Returns the default arguments for email post types.
         *
         * @return array
         */
        private function get_default_email_post_args(): array
        {
        }
        /**
         * Register the 'sent' post status for emails.
         *
         * @return void
         */
        private function register_email_post_sent_status(): void
        {
        }
        /**
         * Extends the email post types with email specific data.
         *
         * @return void
         */
        public function extend_email_post_api()
        {
        }
        /**
         * Registers the API route endpoint for the email editor
         *
         * @return void
         */
        public function register_email_editor_api_routes()
        {
        }
        /**
         * Extends the email theme styles with the email specific styles.
         *
         * @param WP_Theme_JSON $theme Email theme styles.
         * @param WP_Post       $post Email post object.
         * @return WP_Theme_JSON
         */
        public function extend_email_theme_styles(\WP_Theme_JSON $theme, \WP_Post $post): \WP_Theme_JSON
        {
        }
        /**
         * Get the current post object
         *
         * @return array|mixed|WP_Post|null
         */
        public function get_current_post()
        {
        }
        /**
         * Check if the post type is registered for the email editor.
         *
         * @param string|false $post_type The post type to check.
         * @return bool
         */
        public static function is_email_post_type($post_type): bool
        {
        }
        /**
         * Use a custom page template for the email editor frontend rendering.
         *
         * @param string $template post template.
         * @return string
         */
        public function load_email_preview_template($template)
        {
        }
        /**
         * Update the preview post link to remove the preview nonce.
         *
         * @param string  $preview_link The preview post link.
         * @param WP_Post $post The post object.
         * @return string
         */
        public function update_preview_post_link($preview_link, $post)
        {
        }
    }
    /**
     * Class for email styles schema.
     */
    class Email_Styles_Schema
    {
        /**
         * Returns the schema for email styles.
         *
         * @return array
         */
        public function get_schema(): array
        {
        }
    }
    /**
     * Class for replacing personalization tags with their values in the email content.
     */
    class Personalizer
    {
        /**
         * Regex pattern for matching personalization tag names (e.g., "woocommerce/store-url", "user-firstname").
         * Used in both tag detection and parsing.
         */
        private const TAG_NAME_PATTERN = '[a-zA-Z0-9\-\/]+';
        /**
         * Regex pattern for the optional arguments part of a tag token inside a link, e.g. ` default="a [2026]"`.
         * A value quoted right after "=" and closed before a space or "]" is consumed whole, so a "]" inside it
         * does not end the token, while an apostrophe inside an unquoted value (O'Brien) and a quote that is
         * never closed are plain characters. The possessive quantifier stops
         * backtracking, which keeps the scan linear.
         *
         * @internal Shared with the Renderer, which protects tag tokens in the plain-text version; not a public API.
         */
        public const TAG_ARGUMENTS_PATTERN = '(?:\s(?:=(?:"[^"]*"(?=[\s\]])|\'[^\']*\'(?=[\s\]]))|[^\]])*+)?';
        /**
         * Rendering context for HTML content. Tag values are rendered into HTML markup.
         */
        public const RENDERING_CONTEXT_HTML = 'html';
        /**
         * Rendering context for plain-text content (e.g., email subject, preheader, plain-text body).
         * Tag values must be raw text without HTML entities or markup.
         */
        public const RENDERING_CONTEXT_TEXT = 'text';
        /**
         * Rendering context for link destinations. Tag callbacks must return a raw, unescaped URL
         * (or URL component); URL escaping is applied when the attribute is written.
         */
        public const RENDERING_CONTEXT_HREF = 'href';
        /**
         * Reserved key under which the current rendering context is exposed in the context array
         * passed to tag callbacks. Any value set via set_context() under this key is overwritten.
         */
        public const RENDERING_CONTEXT_KEY = 'rendering_context';
        /**
         * Personalization tags registry.
         *
         * @var Personalization_Tags_Registry
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $tags_registry;
        /**
         * Context for personalization tags.
         *
         * The `context` is an associative array containing recipient-specific or
         * campaign-specific data. This data is used to resolve personalization tags
         * and provide input for tag callbacks during email content processing.
         *
         * Example context:
         * array(
         *     'recipient_email' => 'john@example.com', // Recipient's email
         *     'custom_field'    => 'Special Value',    // Custom campaign-specific data
         * )
         *
         * @var array<string, mixed>
         */
        private array $context;
        /**
         * Optional callback intercepting each resolved personalization tag value before
         * it is written into the content.
         *
         * @var (callable(string, string, string): string)|null
         */
        private $value_interceptor = null;
        /**
         * Logger for tag callbacks that fail.
         *
         * @var Email_Editor_Logger|null
         */
        private ?\Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger;
        /**
         * Class constructor with required dependencies.
         *
         * @param Personalization_Tags_Registry $tags_registry Personalization tags registry.
         * @param Email_Editor_Logger|null      $logger Logger for tag callbacks that fail.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tags_Registry $tags_registry, ?\Automattic\WooCommerce\EmailEditor\Engine\Logger\Email_Editor_Logger $logger = null)
        {
        }
        /**
         * Run a tag callback. A callback that throws gives an empty value, so one broken tag does not stop the email.
         *
         * @param Personalization_Tag   $tag The tag.
         * @param string                $rendering_context One of the RENDERING_CONTEXT_* constants.
         * @param array<string, string> $arguments The parsed tag arguments.
         * @return string The tag value.
         */
        private function get_tag_value(\Automattic\WooCommerce\EmailEditor\Engine\PersonalizationTags\Personalization_Tag $tag, string $rendering_context, array $arguments): string
        {
        }
        /**
         * Set the context for personalization.
         *
         * The `context` provides data required for resolving personalization tags
         * during content processing. This method allows the context to be set or updated.
         *
         * Example usage:
         * $personalizer->set_context(array(
         *     'recipient_email' => 'john@example.com',
         * ));
         *
         * @param array<string, mixed> $context Associative array containing personalization data.
         * @return void
         */
        public function set_context(array $context)
        {
        }
        /**
         * Get the current context.
         *
         * The `context` is an associative array containing recipient-specific or
         * campaign-specific data. This data is used to resolve personalization tags
         * and provide input for tag callbacks during email content processing.
         *
         * @return array<string, mixed> The current context.
         */
        public function get_context(): array
        {
        }
        /**
         * Set a callback intercepting each resolved personalization tag value before it is written.
         *
         * The interceptor receives the resolved value (after any context-driven escaping),
         * the raw source text being replaced (the trimmed tag token including arguments,
         * the raw data-link-href attribute value, or the tag token found inside a plain href),
         * and the rendering context of the replacement site — one of the RENDERING_CONTEXT_HTML,
         * RENDERING_CONTEXT_TEXT, or RENDERING_CONTEXT_HREF constants. Its return value is
         * written instead of the resolved value — verbatim in the html and text rendering
         * contexts. In the href rendering context the return value ends up in the href
         * attribute, which WordPress escapes with esc_url(): characters not allowed in URLs
         * (such as curly braces) are stripped and a missing scheme is prepended, so a
         * "{{placeholder}}" return comes out as "http://placeholder". An empty return value
         * in the href rendering context means no replacement — the link is left untouched,
         * just like an empty resolved value. This allows consumers (e.g. bulk-sending integrations)
         * to substitute placeholders for values while recording the values externally.
         *
         * The interceptor persists until cleared by passing null, and the Personalizer
         * instance may be shared with other consumers, so clear or restore the interceptor
         * (e.g. in a finally block) as soon as the work it was registered for is done.
         * The previously registered interceptor is returned to support restoring it.
         *
         * @param callable|null $interceptor The interceptor callback or null to clear. The callback receives
         *                                    the resolved value, the raw source token, and a RENDERING_CONTEXT_* constant.
         * @return callable|null The previously registered interceptor, or null when none was set.
         */
        public function set_value_interceptor(?callable $interceptor): ?callable
        {
        }
        /**
         * Run a resolved value through the registered interceptor, if any.
         *
         * @param string $value The resolved personalization tag value about to be written.
         * @param string $source The raw source text being replaced.
         * @param string $rendering_context One of the RENDERING_CONTEXT_* constants.
         * @return string The value to write.
         */
        private function intercept_value(string $value, string $source, string $rendering_context): string
        {
        }
        /**
         * Personalize the content by replacing the personalization tags with their values.
         *
         * In the text rendering context, tags in "[text](url)" link targets are replaced too. A tag comment that
         * cannot be resolved is removed, since the recipient would see it as text, and so is a link target that
         * is only such a tag.
         *
         * @param string $content The content to personalize.
         * @param string $rendering_context The rendering context of the content — one of the RENDERING_CONTEXT_HTML
         *                                  or RENDERING_CONTEXT_TEXT constants. Unknown values fall back to RENDERING_CONTEXT_HTML.
         * @return string The personalized content.
         */
        public function personalize_content(string $content, string $rendering_context = self::RENDERING_CONTEXT_HTML): string
        {
        }
        /**
         * Replace tags in the "[text](url)" link targets of the Renderer's text version. Only the "](url)" part
         * is matched, so link text with tags or brackets does not matter; the URL may hold one level of "(…)".
         * A target that is only a tag that cannot be resolved is dropped, leaving "[text]", so no raw tag
         * reaches the recipient.
         *
         * @param string $content Plain-text content.
         * @return string The content with link targets personalized.
         */
        private function personalize_text_link_targets(string $content): string
        {
        }
        /**
         * Replace personalization tag tokens embedded in a link URL.
         *
         * @param string $href The href attribute value.
         * @return string|null The href with tokens replaced, or null when nothing was replaced.
         */
        private function personalize_href_tokens(string $href): ?string
        {
        }
        /**
         * Build the context array passed to a tag callback, exposing the rendering context
         * of the current replacement site under the reserved key.
         *
         * @param string $rendering_context One of the RENDERING_CONTEXT_* constants.
         * @return array<string, mixed> The callback context.
         */
        private function get_callback_context(string $rendering_context): array
        {
        }
        /**
         * Parse a personalization tag to the token and attributes.
         *
         * @param string $token The token to parse.
         * @return array{token: string, arguments: array<string, string>} The parsed token.
         */
        private function parse_token(string $token): array
        {
        }
        /**
         * Replace the href attribute of the anchor tag with the personalized value.
         * The replacement uses regular expression to match the shortcode and its attributes.
         *
         * @param string $content The content to replace the link href.
         * @param string $token Personalization tag token.
         * @param string $replacement The callback output to replace the link href.
         * @return string
         */
        private function replace_link_href(string $content, string $token, string $replacement)
        {
        }
    }
    /**
     * Class Send_Preview_Email
     *
     * This class is responsible for handling the functionality to send preview emails.
     * It is part of the email editor integrations utilities.
     *
     * @package Automattic\WooCommerce\EmailEditor\Integrations\Utils
     */
    class Send_Preview_Email
    {
        /**
         * Instance of the Renderer class used for rendering the editor emails.
         *
         * @var Renderer $renderer
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Renderer $renderer;
        /**
         * Instance of the Personalizer class used for rendering personalization tags.
         *
         * @var Personalizer $personalizer
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Personalizer $personalizer;
        /**
         * Send_Preview_Email constructor.
         *
         * @param Renderer     $renderer renderer instance.
         * @param Personalizer $personalizer personalizer instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\Renderer $renderer, \Automattic\WooCommerce\EmailEditor\Engine\Personalizer $personalizer)
        {
        }
        /**
         * Sends a preview email.
         *
         * @param array $data The data required to send the preview email.
         * @return bool Returns true if the preview email was sent successfully, false otherwise.
         * @throws \Exception If the data is invalid.
         */
        public function send_preview_email($data): bool
        {
        }
        /**
         * Renders the HTML content of the post
         *
         * @param \WP_Post $post The WordPress post object.
         * @return string
         */
        public function render_html($post): string
        {
        }
        /**
         * Get the subject of the preview email.
         *
         * @param \WP_Post $post The WordPress post object.
         * @return string
         */
        public function get_preview_email_subject($post): string
        {
        }
        /**
         * Add preview context to email rendering.
         *
         * This filter callback adds the is_user_preview flag and current user information
         * to the rendering context, allowing block renderers to show appropriate preview content.
         *
         * @param array $email_context Email context data.
         * @return array Modified email context with preview flag.
         */
        public function add_preview_context($email_context): array
        {
        }
        /**
         * Personalize the content.
         *
         * @param string $content HTML content.
         * @return string
         */
        public function set_personalize_content(string $content): string
        {
        }
        /**
         * Sends an email preview.
         *
         * @param string $to The recipient email address.
         * @param string $subject The subject of the email.
         * @param string $body The body content of the email.
         * @return bool Returns true if the email was sent successfully, false otherwise.
         */
        public function send_email(string $to, string $subject, string $body): bool
        {
        }
        /**
         * Sets the mail content type. Used by $this->send_email.
         *
         * @param string $content_type The content type to be set for the mail.
         * @return string The content type that was set.
         */
        public function set_mail_content_type(string $content_type): string
        {
        }
        /**
         * Validates the provided data array.
         *
         * @param array $data The data array to be validated.
         *
         * @return void
         * @throws \InvalidArgumentException If the data is invalid.
         */
        private function validate_data(array $data)
        {
        }
        /**
         * Fetches a post_id post object based on the provided post ID.
         *
         * @param int $post_id The ID of the post to fetch.
         * @return \WP_Post The WordPress post object.
         * @throws \Exception If the post is invalid.
         */
        private function fetch_post($post_id): \WP_Post
        {
        }
    }
    /**
     * Class managing the settings for the email editor.
     */
    class Settings_Controller
    {
        const DEFAULT_SETTINGS = array('enableCustomUnits' => array('px', '%'));
        /**
         * Theme controller.
         *
         * @var Theme_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller;
        /**
         * Allowed iframe style handles.
         *
         * @var string[]
         */
        private array $allowed_iframe_style_handles = array();
        /**
         * Assets for iframe editor (component styles, scripts, etc.)
         *
         * @var array
         */
        private array $iframe_assets = array();
        /**
         * Class constructor.
         *
         * @param Theme_Controller $theme_controller Theme controller.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Theme_Controller $theme_controller)
        {
        }
        /**
         * Get the settings for the email editor.
         *
         * @return array
         */
        public function get_settings(): array
        {
        }
        /**
         * Returns the layout settings for the email editor.
         *
         * @return array{contentSize: string, wideSize?: string}
         */
        public function get_layout(): array
        {
        }
        /**
         * Get the email styles.
         *
         * @return array{
         *   spacing: array{
         *     blockGap: string,
         *     padding: array{bottom: string, left: string, right: string, top: string}
         *   },
         *   color: array{
         *     background: string,
         *     text: string
         *   },
         *   typography: array{
         *     fontFamily: string
         *   }
         * }
         */
        public function get_email_styles(): array
        {
        }
        /**
         * Returns the width of the layout without padding.
         *
         * @return string
         */
        public function get_layout_width_without_padding(): string
        {
        }
        /**
         * Parse styles string to array.
         *
         * @param string $styles Styles string.
         * @return array
         */
        public function parse_styles_to_array(string $styles): array
        {
        }
        /**
         * Returns float number parsed from string with pixels.
         *
         * @param string $value Value with pixels.
         * @return float
         */
        public function parse_number_from_string_with_pixels(string $value): float
        {
        }
        /**
         * Returns the theme.
         *
         * @return \WP_Theme_JSON
         */
        public function get_theme(): \WP_Theme_JSON
        {
        }
        /**
         * Translate slug to font size.
         *
         * @param string $font_size Font size slug.
         * @return string
         */
        public function translate_slug_to_font_size(string $font_size): string
        {
        }
        /**
         * Translate a color slug to the color the palette gives it.
         *
         * {@see Theme_Controller::translate_slug_to_color()}.
         *
         * @param string $color_slug Color slug, or a literal color.
         * @return string The color value, or an empty string for a slug the palette does not define.
         */
        public function translate_slug_to_color(string $color_slug): string
        {
        }
        /**
         * Get the allowed iframe style handles.
         *
         * @return array
         */
        private function get_allowed_iframe_style_handles()
        {
        }
        /**
         * Method to initialize iframe assets.
         *
         * @return void
         */
        private function init_iframe_assets(): void
        {
        }
    }
    /**
     * Site Style Sync Controller
     *
     * Manages the live synchronization of site styles to email templates.
     * Converts site theme styles to email-compatible formats while maintaining
     * visual consistency between the site and emails.
     */
    class Site_Style_Sync_Controller
    {
        /**
         * Current site theme data
         *
         * @var WP_Theme_JSON|null
         */
        private ?\WP_Theme_JSON $site_theme = null;
        /**
         * Base theme data for fallback lookups
         *
         * @var array|null
         */
        private ?array $base_theme_data = null;
        /**
         * Email-safe fonts
         *
         * @var array
         */
        private $email_safe_fonts = array();
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Initialize the sync controller
         *
         * Hook into theme changes to trigger automatic sync
         *
         * @return void
         */
        public function initialize(): void
        {
        }
        /**
         * Sync site styles to email theme format
         *
         * @param WP_Theme_JSON|null $base_theme Base theme for fallback values. If null, no fallbacks are used.
         * @return array Email-compatible theme data.
         */
        public function sync_site_styles(?\WP_Theme_JSON $base_theme = null): array
        {
        }
        /**
         * Getter for site theme.
         *
         * @param WP_Theme_JSON|null $base_theme Base theme for fallback values. If null, no fallbacks are used.
         * @return ?WP_Theme_JSON Synced site theme.
         */
        public function get_theme(?\WP_Theme_JSON $base_theme = null): ?\WP_Theme_JSON
        {
        }
        /**
         * Check if site style sync is enabled
         *
         * @return bool
         */
        public function is_sync_enabled(): bool
        {
        }
        /**
         * Invalidate cached site theme data
         *
         * @return void
         */
        public function invalidate_site_theme_cache(): void
        {
        }
        /**
         * Get site theme data
         *
         * @return WP_Theme_JSON
         */
        private function get_site_theme(): \WP_Theme_JSON
        {
        }
        /**
         * Sync settings data from site theme to email-compatible format
         *
         * @param array $site_settings Site theme settings.
         * @return array Email-compatible settings.
         */
        private function sync_settings_data(array $site_settings): array
        {
        }
        /**
         * Sync styles data from site theme to email-compatible format
         *
         * @param array $site_styles Site theme styles.
         * @return array Email-compatible styles.
         */
        private function sync_styles_data(array $site_styles): array
        {
        }
        /**
         * Get email-safe fonts
         *
         * @return array Email-safe fonts.
         */
        public function get_email_safe_fonts(): array
        {
        }
        /**
         * Convert site color styles to email format
         *
         * Returns nothing when email clients can’t render one of the colors, so the email theme’s own
         * text and background apply together. One site color on the other default can be unreadable.
         *
         * @param array $color_styles Site color styles.
         * @return array Email-compatible color styles.
         */
        private function convert_color_styles(array $color_styles): array
        {
        }
        /**
         * Whether the email can use a site color.
         *
         * Either email clients can render it, or it points at a palette color. Only the renderer sees
         * the whole email palette, so it swaps such a reference for its color or leaves it out.
         *
         * @param mixed $color Color value from the site theme.
         * @return bool
         */
        private function is_usable_color($color): bool
        {
        }
        /**
         * Convert site typography styles to email format
         *
         * @param array  $typography_styles Site typography styles.
         * @param string $element Optional element name for context-aware fallbacks.
         * @return array Email-compatible typography styles.
         */
        private function convert_typography_styles(array $typography_styles, string $element = ''): array
        {
        }
        /**
         * Convert site spacing styles to email format
         *
         * @param array $spacing_styles Site spacing styles.
         * @return array Email-compatible spacing styles.
         */
        private function convert_spacing_styles(array $spacing_styles): array
        {
        }
        /**
         * Convert site element styles to email format
         *
         * @param array $element_styles Site element styles.
         * @return array Email-compatible element styles.
         */
        private function convert_element_styles(array $element_styles): array
        {
        }
        /**
         * Convert individual element style to email format
         *
         * @param array  $element_style Site element style.
         * @param string $element_name Element name (e.g., 'h1', 'h2', 'button').
         * @return array Email-compatible element style.
         */
        private function convert_element_style(array $element_style, string $element_name = ''): array
        {
        }
        /**
         * Resolve and assign a single style property
         *
         * @param array         $styles     The source styles array.
         * @param string        $property   The property key to resolve.
         * @param array         $target     The target array to assign the value to.
         * @param callable|null $processor  Optional processor function for the resolved value.
         * @return bool True if the property was resolved and assigned, false otherwise.
         */
        private function resolve_and_assign(array $styles, string $property, array &$target, ?callable $processor = null): bool
        {
        }
        /**
         * Styles may contain references to other styles.
         * This function resolves the reference to the actual value.
         * https://make.wordpress.org/core/2022/10/11/reference-styles-values-in-theme-json/
         * It is not allowed to reference another reference so we don't need to check recursively.
         *
         * @param mixed $style_value Style value that might contain a reference.
         * @return mixed Resolved style value or null when the reference is not found.
         */
        private function resolve_style_value($style_value)
        {
        }
        /**
         * Convert font family to email-safe alternative
         *
         * @param string $font_family Original font family.
         * @return string Email-safe font family.
         */
        private function convert_to_email_safe_font(string $font_family): string
        {
        }
        /**
         * Split a CSS font-family stack into lowercase family names without quotes.
         *
         * @param string $font_family CSS font-family value.
         * @return string[] Family names in stack order.
         */
        private function get_font_names(string $font_family): array
        {
        }
        /**
         * Convert size value to px format with optional fallback
         *
         * @param string      $size Original size value.
         * @param string|null $fallback Fallback value to use if conversion fails.
         * @return string Size in px format.
         */
        private function convert_to_px_size(string $size, ?string $fallback = null): string
        {
        }
        /**
         * Convert spacing values to px format.
         *
         * @param string|array $spacing_values Original spacing values.
         * @param array        $base_path Base path for fallback lookup (e.g., ['styles', 'spacing', 'padding']).
         * @return string|array Spacing values in px format.
         */
        private function convert_spacing_values($spacing_values, array $base_path)
        {
        }
        /**
         * Get value from base theme by path
         *
         * @param array $path Path array for _wp_array_get (e.g., ['styles', 'typography', 'fontSize']).
         * @return string|null Value from base theme or null if not found.
         */
        private function get_base_theme_value(array $path): ?string
        {
        }
    }
    /**
     * E-mail editor works with own theme.json which defines settings for the editor and styles for the e-mail.
     * This class is responsible for accessing data defined by the theme.json.
     */
    class Theme_Controller
    {
        /**
         * Core theme loaded from the WordPress core.
         *
         * @var WP_Theme_JSON
         */
        private \WP_Theme_JSON $core_theme;
        /**
         * Base theme loaded from a file in the package directory.
         *
         * @var WP_Theme_JSON
         */
        private \WP_Theme_JSON $base_theme;
        /**
         * User theme contains user custom styles and settings
         *
         * @var User_Theme
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\User_Theme $user_theme;
        /**
         * Site style sync controller
         *
         * @var Site_Style_Sync_Controller
         */
        private \Automattic\WooCommerce\EmailEditor\Engine\Site_Style_Sync_Controller $site_style_sync_controller;
        /**
         * Theme_Controller constructor.
         */
        public function __construct()
        {
        }
        /**
         * Gets combined theme data from the core and base theme, merged with the user .
         *
         * @return WP_Theme_JSON
         */
        public function get_theme(): \WP_Theme_JSON
        {
        }
        /**
         * Gets combined theme data from the core and base theme and some handpicked settings from the site theme.
         *
         * @return WP_Theme_JSON
         */
        public function get_base_theme(): \WP_Theme_JSON
        {
        }
        /**
         * Replace preset variables with their values.
         *
         * @param array $values Styles array.
         * @param array $presets Presets array.
         * @return array
         */
        private function recursive_replace_presets($values, $presets)
        {
        }
        /**
         * Replace preset variables with their values.
         *
         * @param array $styles Styles array.
         * @return array
         */
        private function recursive_extract_preset_variables($styles)
        {
        }
        /**
         * Get styles for the e-mail.
         *
         * @return array{
         *   spacing: array{
         *     blockGap: string,
         *     padding: array{bottom: string, left: string, right: string, top: string}
         *   },
         *   color: array{
         *     background: string
         *   },
         *   typography: array{
         *     fontFamily: string
         *   }
         * }
         */
        public function get_styles(): array
        {
        }
        /**
         * Get settings from the theme.
         *
         * @return array
         */
        public function get_settings(): array
        {
        }
        /**
         * Get layout settings from the theme.
         *
         * @return array{contentSize: string, wideSize?: string, allowEditing?: bool, allowCustomContentAndWideSize?: bool}
         */
        public function get_layout_settings(): array
        {
        }
        /**
         * Get stylesheet from context.
         *
         * @param string $context Context.
         * @param array  $options Options.
         * @return string
         */
        public function get_stylesheet_from_context($context, $options = array()): string
        {
        }
        /**
         * Get stylesheet for rendering.
         *
         * @param WP_Post|null           $post Post object.
         * @param WP_Block_Template|null $template Template object.
         * @return string
         */
        public function get_stylesheet_for_rendering(?\WP_Post $post = null, $template = null): string
        {
        }
        /**
         * Translate font family slug to font family name.
         *
         * @param string $font_size Font size slug.
         * @return string
         */
        public function translate_slug_to_font_size(string $font_size): string
        {
        }
        /**
         * Translate a color slug to the color the palette gives it.
         *
         * A slug can be missing from the palette because the post was written under a different theme,
         * or came from a palette the email does not carry. {@see Styles_Helper::resolve_color_from_palette()}.
         *
         * @param string $color_slug Color slug, or a literal color.
         * @return string The color value, or an empty string for a slug the palette does not define.
         */
        public function translate_slug_to_color(string $color_slug): string
        {
        }
        /**
         * Returns the map of CSS variables and their values from the theme.
         *
         * @return array
         */
        public function get_variables_values_map(): array
        {
        }
    }
    /**
     * This class is responsible for managing and accessing theme data aka email styles created by users.
     */
    class User_Theme
    {
        private const USER_THEME_POST_NAME = 'wp-global-styles-woocommerce-email';
        private const INITIAL_THEME_DATA = array('version' => 3, 'isGlobalStylesUserThemeJSON' => true);
        /**
         * Core theme loaded from the WordPress core.
         *
         * @var WP_Post | null
         */
        private ?\WP_Post $user_theme_post = null;
        /**
         * Getter for user theme.
         *
         * @throws \Exception If the user theme post cannot be created.
         * @return WP_Theme_JSON
         */
        public function get_theme(): \WP_Theme_JSON
        {
        }
        /**
         * Getter for user theme post.
         * If the post does not exist, it will be created.
         *
         * @throws \Exception If the user theme post cannot be created.
         * @return WP_Post
         */
        public function get_user_theme_post(): \WP_Post
        {
        }
        /**
         * Ensures that the user theme post exists and is loaded.
         *
         * @throws \Exception If the user theme post cannot be created.
         */
        private function ensure_theme_post(): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks {
    /**
     * Shared functionality for block renderers.
     */
    abstract class Abstract_Block_Renderer implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Block_Renderer
    {
        /**
         * Rendering context for calls using the legacy add_spacer() signature.
         *
         * @var Rendering_Context|null
         */
        protected ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $current_rendering_context = null;
        /**
         * Wrapper for wp_style_engine_get_styles which ensures all values are returned.
         *
         * @param array $block_styles Array of block styles.
         * @param bool  $skip_convert_vars If true, --wp_preset--spacing--x type values will be left in the original var:preset:spacing:x format.
         * @return array
         */
        protected function get_styles_from_block(array $block_styles, $skip_convert_vars = false)
        {
        }
        /**
         * Compile objects containing CSS properties to a string.
         *
         * @param array ...$styles Style arrays to compile.
         * @return string
         */
        protected function compile_css(...$styles): string
        {
        }
        /**
         * Extract inner content from a wrapper element.
         *
         * Removes the outer wrapper element (e.g., div) and returns only the inner HTML content.
         * This is useful when you need to strip the wrapper and use only the inner content.
         *
         * @param string $block_content Block content with wrapper element.
         * @param string $tag_name      Tag name of the wrapper element (default: 'div').
         * @return string Inner content without the wrapper element, or original content if wrapper not found.
         */
        protected function get_inner_content(string $block_content, string $tag_name = 'div'): string
        {
        }
        /**
         * Add a spacer around the block for vertical spacing (margin-top).
         *
         * Horizontal root padding is applied uniformly by Content_Renderer::render_block()
         * so that all blocks — including those using render_email_callback without
         * Abstract_Block_Renderer — receive consistent padding.
         *
         * @param string $content The block content.
         * @param array  $email_attrs The email attributes.
         * @return string
         */
        protected function add_spacer($content, $email_attrs): string
        {
        }
        /**
         * Add a spacer around the block with rendering context.
         *
         * @param string                 $content The block content.
         * @param array                  $email_attrs The email attributes.
         * @param Rendering_Context|null $rendering_context Rendering context.
         * @return string
         */
        protected function add_spacer_with_context($content, $email_attrs, ?\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context = null): string
        {
        }
        /**
         * Render the block.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render the block content.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string
         */
        abstract protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string;
    }
    /**
     * Audio block renderer.
     * This renderer handles core/audio blocks for email.
     */
    class Audio extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Render the block.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the audio block content as an audio player for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context (required by parent contract but unused in this implementation).
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Gets the audio icon URL.
         *
         * @return string The audio icon URL.
         */
        private function get_audio_icon_url(): string
        {
        }
    }
    /**
     * Renders a button block.
     *
     * @see https://www.activecampaign.com/blog/email-buttons
     * @see https://documentation.mjml.io/#mj-button
     */
    class Button extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Get styles for the wrapper element.
         *
         * @param array             $block_attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array
         */
        private function get_wrapper_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context)
        {
        }
        /**
         * Get styles for the link element.
         *
         * @param array             $block_attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array
         */
        private function get_link_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context)
        {
        }
        /**
         * Renders the block.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a buttons block.
     */
    class Buttons extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Provides the Flex_Layout_Renderer instance.
         *
         * @var Flex_Layout_Renderer
         */
        private $flex_layout_renderer;
        /**
         * Buttons constructor.
         *
         * @param Flex_Layout_Renderer $flex_layout_renderer Flex layout renderer.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Layout\Flex_Layout_Renderer $flex_layout_renderer)
        {
        }
        /**
         * Render the block.
         *
         * Flex_Layout_Renderer applies margin-top on its inner div/td where Gmail
         * preserves it. Strip margin-top from email_attrs so add_spacer() doesn't
         * apply it again on the outer wrapper (which Gmail ignores).
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content($block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a column block.
     */
    class Column extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Override this method to disable spacing (block gap) for columns.
         * Spacing is applied on wrapping columns block. Columns are rendered side by side so no spacer is needed.
         *
         * @param string $content Content.
         * @param array  $email_attrs Email attributes.
         */
        protected function add_spacer($content, $email_attrs): string
        {
        }
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Based on MJML <mj-column>
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         */
        private function get_block_wrapper(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Returns a table cell width attribute value.
         *
         * @param string $width Column width.
         * @return string
         */
        private function get_width_attribute_value($width): string
        {
        }
    }
    /**
     * Renders a columns block.
     */
    class Columns extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content.
         * BlockGap spacing is handled by Spacing_Preprocessor which sets physical padding on column children.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Based on MJML <mj-section>
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         */
        private function getBlockWrapper(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Cover block renderer.
     * This renderer handles core/cover blocks with proper email-friendly HTML layout.
     */
    class Cover extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the cover block content using a table-based layout for email compatibility.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Build the email-friendly layout for cover blocks.
         *
         * @param string            $inner_content Inner content.
         * @param array             $block_attrs Block attributes.
         * @param string            $block_content Original block content.
         * @param string            $background_image Background image URL.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered HTML.
         */
        private function build_email_layout(string $inner_content, array $block_attrs, string $block_content, string $background_image, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Extract background image from block attributes or HTML content.
         * Returns raw URL - escaping happens at final CSS output context.
         *
         * @param array  $block_attrs Block attributes.
         * @param string $block_content Original block content.
         * @return string Background image URL or empty string.
         */
        private function extract_background_image(array $block_attrs, string $block_content): string
        {
        }
        /**
         * Get minimum height from block attributes.
         *
         * @param array $block_attrs Block attributes.
         * @return string Minimum height value or empty string.
         */
        private function get_minimum_height(array $block_attrs): string
        {
        }
        /**
         * Get background color from block attributes.
         *
         * @param array             $block_attrs Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Background color or empty string.
         */
        private function get_background_color(array $block_attrs, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Validate and sanitize a color value, returning empty string for invalid colors.
         *
         * @param string $color The color value to validate and sanitize.
         * @return string Sanitized color or empty string if invalid.
         */
        private function validate_and_sanitize_color(string $color): string
        {
        }
        /**
         * Build the cover content with background image or color.
         *
         * @param string $inner_content Inner content.
         * @return string Cover content HTML.
         */
        private function build_cover_content(string $inner_content): string
        {
        }
    }
    /**
     * Embed block renderer.
     * This renderer handles core/embed blocks, detecting audio and video provider embeds and rendering them appropriately.
     *
     * Audio providers: Spotify, SoundCloud, Pocket Casts, Mixcloud, ReverbNation - rendered as audio players.
     * Video providers: YouTube, VideoPress, Vimeo, TikTok, Dailymotion - rendered as video thumbnails with play buttons.
     */
    class Embed extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Maximum number of embed HTTP fetch attempts per email render.
         * Covers both embed page fetches (rich cards) and oEmbed thumbnail lookups.
         * Beyond this limit, embeds render without fetching (compact link cards or link fallbacks).
         * Counts attempts, not successes, to cap outbound HTTP requests.
         * Cached results render normally and do not count toward the limit.
         */
        private const MAX_EMBED_FETCHES = 5;
        /**
         * Number of embed HTTP fetch attempts so far by this instance.
         *
         * @var int
         */
        private int $embed_fetch_count = 0;
        /**
         * Check whether an embed HTTP fetch may be performed and count the attempt.
         * Enforces the MAX_EMBED_FETCHES cap shared by embed page fetches and oEmbed thumbnail lookups.
         *
         * @return bool True if the fetch is within the limit and may proceed.
         */
        private function may_attempt_embed_fetch(): bool
        {
        }
        /**
         * Supported audio providers with their configuration.
         *
         * @var array
         */
        private const AUDIO_PROVIDERS = array('pocket-casts' => array('domains' => array('pca.st'), 'base_url' => 'https://pca.st/'), 'spotify' => array('domains' => array('open.spotify.com'), 'base_url' => 'https://open.spotify.com/'), 'soundcloud' => array('domains' => array('soundcloud.com'), 'base_url' => 'https://soundcloud.com/'), 'mixcloud' => array('domains' => array('mixcloud.com'), 'base_url' => 'https://www.mixcloud.com/'), 'reverbnation' => array('domains' => array('reverbnation.com'), 'base_url' => 'https://www.reverbnation.com/'));
        /**
         * Supported video providers with their configuration.
         *
         * @var array
         */
        private const VIDEO_PROVIDERS = array('youtube' => array('domains' => array('youtube.com', 'youtu.be'), 'base_url' => 'https://www.youtube.com/'), 'videopress' => array('domains' => array('videopress.com', 'video.wordpress.com'), 'base_url' => 'https://videopress.com/'), 'vimeo' => array('domains' => array('vimeo.com', 'player.vimeo.com'), 'base_url' => 'https://vimeo.com/'), 'tiktok' => array('domains' => array('tiktok.com'), 'base_url' => 'https://www.tiktok.com/'), 'dailymotion' => array('domains' => array('dailymotion.com', 'dai.ly'), 'base_url' => 'https://www.dailymotion.com/'));
        /**
         * Get all supported providers (audio and video).
         *
         * @return array All supported providers.
         */
        private function get_all_supported_providers(): array
        {
        }
        /**
         * Get all provider configurations (audio and video).
         *
         * @return array All provider configurations.
         */
        private function get_all_provider_configs(): array
        {
        }
        /**
         * Detect provider from content by checking against known domains.
         *
         * @param string $content Content to check for provider domains.
         * @return string Provider name or empty string if not found.
         */
        private function detect_provider_from_domains(string $content): string
        {
        }
        /**
         * Validate URL using both filter_var and wp_http_validate_url.
         *
         * @param string $url URL to validate.
         * @return bool True if URL is valid.
         */
        private function is_valid_url(string $url): bool
        {
        }
        /**
         * Create fallback attributes for link rendering.
         *
         * @param string $url URL for the fallback.
         * @param string $label Label for the fallback.
         * @return array Fallback attributes.
         */
        private function create_fallback_attributes(string $url, string $label): array
        {
        }
        /**
         * Renders the embed block.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the embed itself (player, thumbnail, card or link fallback) without the caption.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_embed(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render the block's figcaption (if any) as a centered block appended below the embed output.
         *
         * @param string $block_content Block content.
         * @return string Caption HTML or empty string.
         */
        private function render_caption(string $block_content): string
        {
        }
        /**
         * Renders the embed block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context (required by parent contract but unused in this implementation).
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Get supported audio or video provider from block attributes or content.
         *
         * @param array  $attr Block attributes.
         * @param string $block_content Block content.
         * @return string Provider name or empty string if not supported.
         */
        private function get_supported_provider(array $attr, string $block_content): string
        {
        }
        /**
         * Extract URL from block content using DOM parsing.
         *
         * @param string $block_content Block content HTML.
         * @return string Extracted URL or empty string.
         */
        private function extract_url_from_content(string $block_content): string
        {
        }
        /**
         * Extract provider URL from block attributes or content.
         *
         * @param array  $attr Block attributes.
         * @param string $block_content Block content.
         * @return string Provider URL or empty string.
         */
        private function extract_provider_url(array $attr, string $block_content): string
        {
        }
        /**
         * Get appropriate label for the provider.
         *
         * @param string $provider Provider name.
         * @param array  $attr Block attributes.
         * @return string Label for the provider.
         */
        private function get_provider_label(string $provider, array $attr): string
        {
        }
        /**
         * Get translated label for a provider.
         *
         * @param string $provider Provider name.
         * @return string Translated label for the provider.
         */
        private function get_translated_provider_label(string $provider): string
        {
        }
        /**
         * Render a simple link fallback for non-supported embeds.
         *
         * @param array             $attr Block attributes.
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered link or empty string if no valid URL.
         */
        private function render_link_fallback(array $attr, string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Get base URL for a provider when specific URL extraction fails.
         *
         * @param string $provider Provider name.
         * @return string Base URL for the provider or empty string.
         */
        private function get_provider_base_url(string $provider): string
        {
        }
        /**
         * Check if a provider is a video provider.
         *
         * @param string $provider Provider name.
         * @return bool True if video provider.
         */
        private function is_video_provider(string $provider): bool
        {
        }
        /**
         * Validate that a URL's host matches the expected provider's domains.
         * This prevents SSRF when provider is set via user-controlled attributes.
         *
         * @param string $url      URL to validate.
         * @param string $provider Provider name.
         * @return bool True if URL host matches provider domains.
         */
        private function url_matches_provider(string $url, string $provider): bool
        {
        }
        /**
         * Render a video embed using the Video renderer.
         *
         * @param string            $url URL of the video.
         * @param string            $provider Provider name.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @param string            $block_content Original block content.
         * @return string Rendered video embed or fallback.
         */
        private function render_video_embed(string $url, string $provider, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, string $block_content): string
        {
        }
        /**
         * Get video thumbnail URL for supported providers.
         *
         * @param string $url Video URL.
         * @param string $provider Provider name.
         * @return string Thumbnail URL or empty string.
         */
        private function get_video_thumbnail_url(string $url, string $provider): string
        {
        }
        /**
         * Extract YouTube video thumbnail URL.
         *
         * @param string $url YouTube video URL.
         * @return string Thumbnail URL or empty string.
         */
        private function get_youtube_thumbnail(string $url): string
        {
        }
        /**
         * Extract a video thumbnail URL via the WordPress oEmbed API.
         * Used by providers that expose thumbnails through oEmbed (e.g. VideoPress, Vimeo).
         * Results are cached using transients to avoid repeated HTTP requests.
         *
         * Note: URL validation against the provider's domains is done in render_video_embed()
         * via url_matches_provider() before this method is called.
         *
         * @param string $url Video URL (pre-validated by caller).
         * @return string Thumbnail URL or empty string.
         */
        private function get_oembed_thumbnail(string $url): string
        {
        }
        /**
         * Fetch metadata from a WordPress embed page.
         *
         * WordPress sites expose a {url}/embed/ endpoint that renders a post preview
         * containing the title, excerpt, featured image, provider name, and site icon.
         * This single fetch provides all the data needed for the rich embed card.
         *
         * @param string $url URL of the post to fetch metadata for.
         * @return array{ title: string, thumbnail_url: string, provider_name: string, provider_url: string, excerpt: string, site_icon_url: string } Embed page metadata.
         */
        private function fetch_embed_page_data(string $url): array
        {
        }
        /**
         * Render a link embed as a rich card using data from the WordPress embed page.
         *
         * @param string            $url URL to render as a card.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered card HTML or empty string if embed page data is insufficient.
         */
        private function render_link_embed_card(string $url, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render a compact link card for embeds that exceed the rich card cap.
         * Displays the URL in a bordered card without making any HTTP requests.
         *
         * @param string            $url URL to render.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered compact link card HTML.
         */
        private function render_compact_link_card(string $url, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Fallback block renderer.
     * This renderer is used when no specific renderer is found for a block.
     *
     * AbstractBlockRenderer applies some adjustments to the block content, like adding spacers.
     * By using fallback renderer for all blocks we apply there adjustments to all blocks that don't have any renderer.
     *
     * We need to find a better abstraction/architecture for this.
     */
    class Fallback extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content($block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Gallery block renderer.
     * This renderer handles core/gallery blocks with proper email-friendly HTML layout.
     */
    class Gallery extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the gallery block content using a table-based layout.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Estimate the rendered width (in px) of the gallery cell that holds a given image.
         *
         * The gallery packs images into rows of `$columns`. A complete row splits the layout width
         * evenly, but an incomplete final row is distributed across only its remaining images — a lone
         * trailing image spans the full width (see {@see build_gallery_row_table()}). Sizing the crop to
         * the actual cell keeps an image CDN from serving an undersized file for such images.
         *
         * @param int $index Zero-based index of the image among the rendered images.
         * @param int $image_count Total number of rendered images.
         * @param int $columns Number of gallery columns.
         * @param int $layout_width Available layout width in px.
         * @return int Cell width in px (at least 1).
         */
        private function get_cell_width(int $index, int $image_count, int $columns, int $layout_width): int
        {
        }
        /**
         * Extract all images from gallery content with their links and captions.
         *
         * @param string $block_content The rendered gallery block HTML.
         * @param array  $parsed_block The parsed block data.
         * @param int    $columns Number of gallery columns.
         * @param int    $layout_width Available layout width in px.
         * @return array Array of sanitized image HTML strings.
         */
        private function extract_images_from_gallery_content(string $block_content, array $parsed_block, int $columns, int $layout_width): array
        {
        }
        /**
         * Extract and sanitize image with optional link and caption from HTML content.
         * This is the unified method that handles all image extraction scenarios.
         *
         * @param string      $html_content HTML content containing the image.
         * @param string|null $aspect_ratio Optional aspect ratio (e.g. "1" or "4/3") to crop the image to.
         * @param int         $cell_width Estimated display width of the gallery cell in px.
         * @param array       $image_attrs Parsed attributes of the core/image block (id, sizeSlug, ...).
         * @return string Sanitized image HTML with proper link and caption handling.
         */
        private function extract_image_from_html(string $html_content, ?string $aspect_ratio = null, int $cell_width = 0, array $image_attrs = array()): string
        {
        }
        /**
         * Sanitize a raw gallery <img>, apply the optional aspect-ratio crop, then normalize it for
         * email rendering.
         *
         * This is the single entry point every extraction path uses so image hardening (dropping the
         * web-only class and reining in an oversized raw width) is applied consistently, whether the
         * image is linked, unlinked, or cropped.
         *
         * @param string      $raw_img_html Raw <img> HTML extracted from the block content.
         * @param string|null $aspect_ratio Optional aspect ratio (e.g. "1" or "4/3") to crop the image to.
         * @param int         $cell_width Estimated display width of the gallery cell in px.
         * @param array       $image_attrs Parsed attributes of the core/image block (id, sizeSlug, ...).
         * @return string Prepared <img> HTML, or empty string when the image is invalid.
         */
        private function prepare_image_html(string $raw_img_html, ?string $aspect_ratio, int $cell_width, array $image_attrs): string
        {
        }
        /**
         * Normalize a gallery <img> for email: drop the web-only class and rein in an oversized raw width.
         *
         * The block editor stores the intrinsic `width`/`height` of the original file (e.g. `width="2560"`).
         * Outlook honors that raw width literally — blowing a thumbnail-sized cell wide open. The
         * core/image renderer avoids this with add_image_dimensions(); the gallery path (which sizes to a
         * per-cell width rather than the block width) needs the equivalent tailored to its cell model. We
         * clamp the width down to the cell it renders in, but only when the stored width exceeds it,
         * scaling any height to keep the aspect ratio. An image with no explicit width is left responsive
         * (no attribute added), and a width already at or below the cell width is untouched — so the
         * concrete dimensions the aspect-ratio crop sets for a server-cropped file, and the deliberately
         * dimensionless CSS-crop fallback, are both preserved.
         *
         * The other web-only attributes core emits (`srcset`, `sizes`, `loading`, `decoding`) are already
         * stripped upstream by {@see Html_Processing_Helper::sanitize_image_html()}, whose allowlist keeps
         * only src/alt/width/height/class/style; the `class` is the one web-only attribute it preserves, so
         * that is all we remove here (matching the core/image renderer, which also drops it).
         *
         * @param string $img_html Sanitized <img> HTML.
         * @param int    $cell_width Estimated display width of the gallery cell in px.
         * @return string The normalized <img> HTML.
         */
        private function normalize_image_for_email(string $img_html, int $cell_width): string
        {
        }
        /**
         * Apply an aspect-ratio crop to a sanitized <img> tag.
         *
         * Email clients can't crop client-side reliably (`object-fit`/`aspect-ratio` are unsupported in
         * Gmail), so the only way to truly honor the crop everywhere is to serve an already-cropped image
         * file. This method exposes the {@see 'woocommerce_email_editor_gallery_cropped_image_url'} filter
         * so integrations (e.g. Jetpack/Photon on WordPress.com) can rewrite the image URL to a
         * server-cropped version. When that happens, the image is given concrete `width`/`height`
         * dimensions so it renders correctly even in clients without CSS crop support.
         *
         * When no integration crops the URL (e.g. self-hosted sites with no image CDN), the method falls
         * back to inline `aspect-ratio` + `object-fit: cover` CSS. Clients that support it (Apple Mail,
         * iOS Mail, modern webmail) render the crop; the rest fall back to the natural aspect ratio,
         * matching the previous behavior with no regression.
         *
         * @param string      $img_html Sanitized <img> HTML.
         * @param string|null $aspect_ratio Aspect ratio to apply (e.g. "1" or "4/3").
         * @param int         $cell_width Estimated display width of the gallery cell in px.
         * @param array       $image_attrs Parsed attributes of the core/image block (id, sizeSlug, ...).
         * @return string Image HTML with the crop applied, or the input unchanged when no valid ratio.
         */
        private function apply_aspect_ratio_crop(string $img_html, ?string $aspect_ratio, int $cell_width = 0, array $image_attrs = array()): string
        {
        }
        /**
         * Extract gallery-level caption from the original block content.
         *
         * @param string $block_content Original block content.
         * @return string Gallery caption or empty string if not found.
         */
        private function extract_gallery_caption(string $block_content): string
        {
        }
        /**
         * Build the email-friendly layout for gallery blocks.
         *
         * @param array             $gallery_images Array of image HTML strings.
         * @param array             $parsed_block Full parsed block data.
         * @param string            $block_content Original block content.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered HTML.
         */
        private function build_email_layout(array $gallery_images, array $parsed_block, string $block_content, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Build the gallery table structure with proper rows and cells.
         * Uses the tiled gallery pattern: separate tables for each row, then wrap in main table.
         *
         * @param array $gallery_images Array of image HTML strings.
         * @param int   $columns Number of columns.
         * @return string Gallery table HTML.
         */
        private function build_gallery_table(array $gallery_images, int $columns): string
        {
        }
        /**
         * Build a single gallery row as a separate table (following tiled gallery pattern).
         *
         * @param array $row_images Images for this row.
         * @param int   $total_columns Total number of columns.
         * @param int   $cell_padding Cell padding.
         * @return string Row table HTML.
         */
        private function build_gallery_row_table(array $row_images, int $total_columns, int $cell_padding): string
        {
        }
        /**
         * Get the columns value from block attributes.
         *
         * @param array $block_attrs Block attributes.
         * @return int Number of columns (1-8).
         */
        private function get_columns_from_attributes(array $block_attrs): int
        {
        }
    }
    /**
     * Renders a group block.
     */
    class Group extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Returns the block wrapper.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         */
        private function get_block_wrapper(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Remove horizontal padding properties from compiled cell styles.
         *
         * Used when suppress-horizontal-padding is set to prevent the group
         * from applying its own horizontal padding (which has been distributed
         * per-block by the Spacing_Preprocessor).
         *
         * @param array $cell_styles The compiled cell styles from Styles_Helper::get_block_styles().
         * @return array Styles with horizontal padding removed.
         */
        private function remove_horizontal_padding(array $cell_styles): array
        {
        }
    }
    /**
     * Renders an image block.
     */
    class Image extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Apply rounded style to the image.
         *
         * @param string $block_content Block content.
         * @param array  $parsed_block Parsed block.
         */
        private function apply_rounded_style(string $block_content, array $parsed_block): string
        {
        }
        /**
         * When the width is not set, it's important to get it for the image to be displayed correctly
         *
         * @param array  $parsed_block Parsed block.
         * @param string $image_url Image URL.
         */
        private function add_image_size_when_missing(array $parsed_block, string $image_url): array
        {
        }
        /**
         * Get the width of an image stored locally in the uploads directory.
         *
         * Only local files are measured. External URLs return null so the caller
         * can fall back to the max width.
         *
         * @param string $image_url Image URL.
         * @return int|null Image width in pixels, or null if it can't be determined locally.
         */
        private function get_local_image_width(string $image_url): ?int
        {
        }
        /**
         * Apply border style to the image.
         *
         * @param string $block_content Block content.
         * @param array  $parsed_block Parsed block.
         * @param string $class_name Class name.
         */
        private function apply_image_border_style(string $block_content, array $parsed_block, string $class_name): string
        {
        }
        /**
         * Get the border radius to apply to the image so it sits flush inside the bordered wrapper cell.
         *
         * The border is rendered on the wrapper cell, so the image radius is reduced by the border
         * width (clamped to 0). Returns a CSS value (single radius or a four-value shorthand), or an
         * empty string when there's no radius to apply.
         *
         * @param array $parsed_block Parsed block.
         */
        private function get_inner_image_border_radius(array $parsed_block): string
        {
        }
        /**
         * Get the largest border width (in px) across all sides.
         *
         * @param array $border Border style attributes.
         */
        private function get_max_border_width(array $border): float
        {
        }
        /**
         * Reduce a single border radius value by the border width, clamped to 0.
         *
         * Only px (or unitless) values can be combined with the px border width; other units are
         * returned unchanged.
         *
         * @param mixed $radius Border radius value (e.g. "20px"). Non-scalar values are treated as 0.
         * @param float $border_width Border width in px.
         */
        private function reduce_radius_by_border_width($radius, float $border_width): string
        {
        }
        /**
         * Settings width and height attributes for images is important for MS Outlook.
         *
         * @param string $block_content Block content.
         * @param array  $parsed_block Parsed block.
         */
        private function add_image_dimensions(string $block_content, array $parsed_block): string
        {
        }
        /**
         * Swap a cropped image for a server-cropped file when an integration provides one.
         *
         * The block's crop is saved as `aspect-ratio` and `object-fit` CSS, which Gmail and Outlook ignore.
         * A file that is already cropped renders the same everywhere once it carries the crop's dimensions.
         * Without one the image keeps its own ratio, since a crop height on the full file would squash it.
         *
         * @param string $block_content Image HTML.
         * @param array  $parsed_block Parsed block.
         */
        private function apply_server_crop(string $block_content, array $parsed_block): string
        {
        }
        /**
         * Scale the image's saved height attribute to the width the email renders it at.
         *
         * Outlook renders with Word's engine, which sizes an image from its width and height
         * attributes and ignores the inlined `height: auto`. A saved height left beside a rewritten
         * width therefore stretches the image, so the height is scaled by the same factor.
         *
         * The height is left alone when either saved dimension is missing or non-numeric, since there
         * is then no ratio to scale by.
         *
         * @param \WP_HTML_Tag_Processor $html Processor positioned on the img tag.
         * @param float                  $new_width Width in pixels the image is rendered at.
         */
        private function scale_height_attribute(\WP_HTML_Tag_Processor $html, float $new_width): void
        {
        }
        /**
         * Add core's caption class to the caption element when it is missing.
         *
         * Image captions saved before WordPress 6.2 carry no class, and the email's caption styles key
         * off that class, so without it a saved caption color never reaches them.
         *
         * @param string $caption_html Caption HTML.
         * @return string Caption HTML carrying the caption class.
         */
        private function add_caption_class(string $caption_html): string
        {
        }
        /**
         * This method configure the font size of the caption because it's set to 0 for the parent element to avoid unexpected white spaces
         * We try to use font-size passed down from the parent element $parsedBlock['email_attrs']['font-size'], but if it's not set, we use the default font-size from the email theme.
         *
         * @param Rendering_Context $rendering_context Rendering context.
         * @param array             $parsed_block Parsed block.
         */
        private function get_caption_styles(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, array $parsed_block): string
        {
        }
        /**
         * Based on MJML <mj-image> but because MJML doesn't support captions, our solution is a bit different
         *
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @param string|null       $caption Caption.
         * @param string|null       $anchor_tag_href Anchor tag href.
         * @param string|null       $anchor_data_link_href Anchor data-link-href attribute for personalization tags.
         */
        private function get_block_wrapper(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, ?string $caption, ?string $anchor_tag_href, ?string $anchor_data_link_href = null): string
        {
        }
        /**
         * Add style to the element.
         *
         * @param string                                       $block_content Block content.
         * @param array{tag_name: string, class_name?: string} $tag Tag to add style to.
         * @param string                                       $style Style to add.
         */
        private function add_style_to_element($block_content, array $tag, string $style): string
        {
        }
        /**
         * Remove style attribute from the element.
         *
         * @param string                                       $block_content Block content.
         * @param array{tag_name: string, class_name?: string} $tag Tag to remove style from.
         * @param string                                       $style_name Name of the style to remove.
         */
        private function remove_style_attribute_from_element($block_content, array $tag, string $style_name): string
        {
        }
        /**
         * Parse block content to get image URL, image HTML and caption HTML.
         *
         * @param string $block_content Block content.
         * @return array{imageUrl: string, image: string, caption: string, class: string, anchor_tag_href: string, anchor_data_link_href: string}|null
         */
        private function parse_block_content(string $block_content): ?array
        {
        }
        /**
         * Keep only the image attributes that are useful in an email.
         *
         * The inline style stays as saved, because it carries the block's crop (aspect-ratio and object-fit).
         *
         * @param string $content_html Content HTML.
         */
        private function cleanup_image_html(string $content_html): string
        {
        }
    }
    /**
     * Renders a list block.
     * We have to avoid using keyword `List`
     */
    class List_Block extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Render the block.
         *
         * The render_content() method applies margin-top on its inner wrapper div
         * where Gmail preserves it. Strip margin-top from email_attrs so
         * add_spacer() doesn't apply it again on the outer wrapper.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string
         */
        public function render(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a list item block.
     */
    class List_Item extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Override this method to disable spacing (block gap) for list items.
         *
         * @param string $content Content.
         * @param array  $email_attrs Email attributes.
         */
        protected function add_spacer($content, $email_attrs): string
        {
        }
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content($block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Media-text block renderer.
     * This renderer handles core/media-text blocks with proper email-friendly HTML layout.
     */
    class Media_Text extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the media-text block content using a direct table-based layout.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Extract media content from the HTML block content.
         *
         * @param string $block_content Raw block content.
         * @return string Media HTML content or empty string if not found.
         */
        private function extract_media_from_html(string $block_content): string
        {
        }
        /**
         * Build the email-friendly layout for media-text blocks.
         *
         * @param string            $media_content Media HTML content.
         * @param string            $text_content Text content.
         * @param array             $block_attrs Block attributes.
         * @param string            $block_content Original block content.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string Rendered HTML.
         */
        private function build_email_layout(string $media_content, string $text_content, array $block_attrs, string $block_content, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Get the vertical alignment value from block attributes.
         *
         * @param array $block_attrs Block attributes.
         * @return string CSS vertical-align value.
         */
        private function get_vertical_alignment_from_attributes(array $block_attrs): string
        {
        }
        /**
         * Get the media width value from block attributes.
         *
         * @param array $block_attrs Block attributes.
         * @return int Media width percentage (1-99).
         */
        private function get_media_width_from_attributes(array $block_attrs): int
        {
        }
        /**
         * Wrap media content with a link if it's not already wrapped.
         *
         * @param string $media_content The media content (inner content from figure element).
         * @param string $href The URL to link to.
         * @return string Media content wrapped with link.
         */
        private function wrap_media_with_link(string $media_content, string $href): string
        {
        }
    }
    /**
     * Stateless renderer for core/post-content block.
     *
     * This renderer replaces WordPress's default render_block_core_post_content()
     * which uses a static $seen_ids array that causes issues when rendering multiple
     * emails in a single request (e.g., MailPoet batch processing).
     *
     * Unlike other block renderers, this class does NOT extend Abstract_Block_Renderer
     * because it needs to directly replace WordPress's render_callback with a method
     * that matches the exact signature expected by WordPress.
     */
    class Post_Content
    {
        /**
         * Stateless render callback for core/post-content block.
         *
         * This implementation avoids using get_the_content() which relies on
         * global query state, and instead directly accesses post content
         * and applies the_content filter for processing.
         *
         * Key differences from WordPress's implementation:
         * - No static $seen_ids array (allows multiple renders in same request)
         * - Uses direct post content access instead of get_the_content()
         * - Properly backs up and restores global state
         *
         * IMPORTANT: This method is only set as the render_callback during email rendering.
         * Outside of email rendering, the original callback is restored, so this method
         * will never be called in non-email contexts.
         *
         * @param array     $attributes Block attributes.
         * @param string    $content    Block content.
         * @param \WP_Block $block      Block instance.
         * @return string Rendered post content HTML.
         */
        public function render_stateless($attributes, $content, $block): string
        {
        }
        /**
         * Remove web-only attributes that were saved in the post content, such as in pasted HTML.
         *
         * @param string $content Rendered post content.
         * @return string Content without the web-only image attributes.
         */
        private function remove_web_only_image_attributes(string $content): string
        {
        }
    }
    /**
     * Renders a `core/post-template` block (the repeater inside a Query Loop) for email.
     *
     * WordPress renders `core/post-template` as a `<ul class="wp-block-post-template">` whose grid is
     * laid out with CSS grid/flex. Email clients (Outlook especially) don't support those, so the grid
     * collapses to a single stacked column. This renderer re-flows the already-rendered `<li>` items
     * into an email-safe, table-based column layout — mirroring how the Gallery renderer arranges
     * images (see {@see Gallery::build_gallery_table()}).
     *
     * The list items arrive already rendered (post-template is a dynamic block, so `$block_content`
     * holds the final `<ul><li>…</li></ul>`), so this renderer never re-runs the query. Each item's
     * image is extracted and rebuilt as a clean, responsive `<img>` sitting directly in its grid cell —
     * the same shape the Gallery renderer emits. This is deliberate: the images WordPress renders inside
     * a post-template `<li>` are wrapped in fixed-width, auto-layout tables (`<td width="520">`) that
     * were never sized for email, and a nested `width: 100%` image inside them collapses to a few pixels
     * in Gmail (the width has no resolvable basis). Hoisting the image into the grid cell gives it a
     * definite basis so it fills its column and scales down on mobile. An item with no image falls back
     * to its original markup untouched (text content stacks correctly on its own).
     */
    class Post_Template extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Upper bound on grid columns, matching the maximum the core grid layout control allows (its
         * Columns range control tops out at 16). Honors any column count an author can pick in the editor,
         * while still bounding an out-of-range hand-edited value so it can't emit a runaway number of cells.
         */
        private const MAX_COLUMNS = 16;
        /**
         * Per-cell padding (px) that stands in for the grid's `gap` between items.
         */
        private const CELL_PADDING = 8;
        /**
         * Responsive image style applied to every rebuilt grid image. `width: 100%` fills the column,
         * `max-width: 100%` lets it scale down on narrow viewports, and `height: auto` keeps the ratio.
         * The explicit `width` attribute (set alongside this) is the Outlook fallback, since Outlook
         * ignores `max-width`.
         */
        private const IMAGE_STYLE = 'border: 0; line-height: 100%; width: 100%; max-width: 100%; height: auto; display: block;';
        /**
         * Renders the post-template block content using a table-based grid layout.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Locate the post-template list within the rendered content.
         *
         * The list is matched by its `wp-block-post-template` class rather than by being the first
         * `<ul>`, so a sibling list that happens to appear earlier in the markup can't be mistaken for
         * the repeater. Returns null when no such list is present.
         *
         * @param Dom_Document_Helper $dom Parsed block content.
         * @return \DOMElement|null
         */
        private function find_post_template_list(\Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $dom): ?\DOMElement
        {
        }
        /**
         * Extract the inner HTML of each direct-child `<li>` of the post-template list.
         *
         * Only direct children are collected, so a nested list inside a post's content (e.g. a
         * `core/list` in an excerpt) contributes its markup to the item it lives in rather than being
         * mistaken for additional repeater items.
         *
         * @param Dom_Document_Helper $dom Parsed block content.
         * @param \DOMElement         $list_element The post-template list element.
         * @return array<int, string> Inner HTML of each list item, in document order.
         */
        private function extract_list_items(\Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $dom, \DOMElement $list_element): array
        {
        }
        /**
         * Determine how many columns the grid should render.
         *
         * Prefers the block's own `layout.columnCount` attribute and falls back to the `columns-N` class
         * WordPress core stamps on the rendered list, so it still works when the parsed attributes are
         * sparse. Non-grid/flex layouts always resolve to a single (stacked) column.
         *
         * @param array               $parsed_block Parsed block data.
         * @param Dom_Document_Helper $dom Parsed block content.
         * @param \DOMElement         $list_element The post-template list element.
         * @return int Column count (at least 1).
         */
        private function get_column_count(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $dom, \DOMElement $list_element): int
        {
        }
        /**
         * Build the grid as one `<table>` per row wrapped in a container table.
         *
         * Follows the tiled-gallery pattern ({@see Gallery::build_gallery_table()}): items are chunked
         * into rows of `$columns` and each row is its own fixed-layout table, so every cell keeps a
         * consistent width regardless of how many items the final (possibly partial) row holds.
         *
         * @param array<int, string>  $items Inner HTML of each list item.
         * @param int                 $columns Number of columns.
         * @param Dom_Document_Helper $dom Parsed block content.
         * @param \DOMElement         $list_element The post-template list element (for wrapper classes).
         * @param int                 $layout_width Available layout width in px.
         * @return string Grid table HTML.
         */
        private function build_grid_table(array $items, int $columns, \Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $dom, \DOMElement $list_element, int $layout_width): string
        {
        }
        /**
         * Estimate the rendered pixel width of a single grid cell's content area.
         *
         * The layout width is split evenly across the columns and the per-cell padding is removed from
         * both sides. Used to give each rebuilt image a concrete `width` attribute (the Outlook fallback)
         * instead of the intrinsic file width, which Outlook would otherwise honor literally and blow the
         * cell open.
         *
         * @param int $layout_width Available layout width in px.
         * @param int $columns Number of columns (>= 2; a grid is only built for multi-column layouts).
         * @return int Cell content width in px (at least 1).
         */
        private function get_cell_width(int $layout_width, int $columns): int
        {
        }
        /**
         * Build a single grid row as its own fixed-layout table.
         *
         * Every cell is a fixed `100 / $columns` percent wide and a partial final row is padded with
         * empty cells, so items stay aligned to their column and keep a uniform width across rows (unlike
         * the gallery, which stretches a partial row to fill the width). This matches how a CSS grid keeps
         * column tracks consistent — important when the items are logos that shouldn't change size row to
         * row.
         *
         * @param array<int, string> $row_items Inner HTML of the items in this row.
         * @param int                $columns Total number of columns.
         * @param int                $cell_width Cell content width in px.
         * @return string Row table HTML.
         */
        private function build_grid_row(array $row_items, int $columns, int $cell_width): string
        {
        }
        /**
         * Turn a rendered `<li>`'s inner HTML into email-safe cell content.
         *
         * Each image in the item is rebuilt as a clean, responsive `<img>` (preserving its link) sitting
         * directly in the cell, so its width resolves against the grid column instead of collapsing inside
         * the fixed-width wrapper tables WordPress renders around it. Any non-image content the card holds
         * (post title, date, excerpt) is kept below the image, so a post grid isn't reduced to bare images.
         *
         * When the card is image-only (e.g. a featured-image sponsor grid) the leftover is nothing but the
         * now-empty wrapper shells, which are dropped so the output stays a clean logo grid. An item with no
         * image at all is returned unchanged — its text stacks correctly without intervention.
         *
         * @param string $item_html Inner HTML of a single list item.
         * @param int    $cell_width Cell content width in px.
         * @return string Cell content HTML.
         */
        private function prepare_item_content(string $item_html, int $cell_width): string
        {
        }
        /**
         * Choose which element to strip when hoisting an image, so the preserved remainder is clean.
         *
         * Climbs from the image through every ancestor that wraps nothing but that single image — no text,
         * no other media — and returns the outermost such wrapper. This removes the whole empty
         * `<figure>`/`<a>`/layout-table shell WordPress renders around a featured image in one go, rather
         * than leaving hollow, padded cells behind. Climbing stops as soon as an ancestor holds real
         * content, so a sibling title/date (outside the image's wrapper) and a `<figcaption>` (whose text
         * lives on the figure) are both preserved.
         *
         * @param \DOMElement $img_element The image element being hoisted.
         * @return \DOMElement The element to remove from the item.
         */
        private function find_image_removal_target(\DOMElement $img_element): \DOMElement
        {
        }
        /**
         * Count the media elements (images and embeds) contained within an element.
         *
         * @param \DOMElement $element The element to inspect.
         * @return int
         */
        private function count_media_descendants(\DOMElement $element): int
        {
        }
        /**
         * Read back the card content left after the images were removed, or an empty string when nothing
         * but structural wrapper shells remain (so image-only cards stay a clean grid).
         *
         * @param Dom_Document_Helper $item_dom The item DOM after image removal.
         * @return string
         */
        private function extract_remaining_content(\Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $item_dom): string
        {
        }
        /**
         * Strip markup that has no place in an email from the preserved remainder: `<script>`/`<style>`
         * elements and inline event-handler (`on*`) attributes.
         *
         * The images beside this content are already sanitized when they're rebuilt, so this keeps the
         * reconstructed cell internally consistent. It intentionally leaves `style` attributes and all
         * structural markup in place, so legitimate card content (title/date/excerpt) renders unchanged —
         * core never emits scripts or handlers there, making this a no-op for real content. Scoped to this
         * renderer's grid path only; it operates on the local item DOM and touches no shared helper.
         *
         * @param Dom_Document_Helper $item_dom The item DOM to clean in place.
         */
        private function strip_unsafe_markup(\Automattic\WooCommerce\EmailEditor\Integrations\Utils\Dom_Document_Helper $item_dom): void
        {
        }
        /**
         * Return the href of the nearest ancestor `<a>` of the given image, or an empty string.
         *
         * @param \DOMElement $img_element The image element.
         * @return string
         */
        private function find_link_href(\DOMElement $img_element): string
        {
        }
        /**
         * Sanitize a raw `<img>` and normalize it for a grid cell.
         *
         * Reuses {@see Html_Processing_Helper::sanitize_image_html()} for the security pass (attribute
         * allowlist, URL/style sanitizing), then pins the display width to the cell and replaces the
         * web-only styling with the responsive email style. WordPress stores the intrinsic file width
         * (e.g. `width="1024"`) which Outlook honors literally, and the core web style carries a
         * `width: 100%` that collapses once the image is out of a CSS grid — so both are overwritten with
         * a concrete cell width plus {@see self::IMAGE_STYLE}.
         *
         * @param string $img_html Raw `<img>` HTML.
         * @param int    $cell_width Cell content width in px.
         * @return string Normalized `<img>` HTML, or an empty string when the image has no usable src.
         */
        private function normalize_image_for_email(string $img_html, int $cell_width): string
        {
        }
    }
    /**
     * Renders a quote block.
     */
    class Quote extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Returns the citation content with a wrapper.
         *
         * @param string            $citation_content The citation text.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context instance.
         * @return string The wrapped citation HTML or empty string if no citation.
         */
        private function get_citation_wrapper(string $citation_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Returns the block wrapper.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         */
        private function get_block_wrapper(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Get explicit quote alignment when authored.
         *
         * @param array  $block_attributes Block attributes.
         * @param string $original_classname Original quote classes.
         * @return string|null
         */
        private function get_authored_alignment(array $block_attributes, string $original_classname): ?string
        {
        }
        /**
         * Check whether quote border was explicitly authored.
         *
         * @param array $block_attributes Block attributes.
         * @return bool
         */
        private function has_authored_border(array $block_attributes): bool
        {
        }
    }
    /**
     * Renders a separator block as a table, since email clients style <hr> inconsistently.
     */
    class Separator extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Widest the dots row may get, in px, so it fits a 320px phone screen after the email’s padding.
         * The editor CSS in theme.json uses the same limit.
         */
        private const MAX_DOTS_WIDTH = 240;
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Returns the separator color: the color picked in the editor, or the inherited text color.
         *
         * The editor stores the separator color as the background color.
         *
         * @param array             $attributes Block attributes.
         * @param array             $email_attrs Email attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         */
        private function get_color(array $attributes, array $email_attrs, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Reads a hex or rgb()/rgba() color as [ red, green, blue, alpha ], or null for any other format.
         *
         * @param string $color Color.
         * @return array{0: int, 1: int, 2: int, 3: float}|null
         */
        private function parse_color(string $color): ?array
        {
        }
    }
    /**
     * Renders a social link block.
     */
    class Social_Link extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content($block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders the social links block.
     */
    class Social_Links extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Cache of the core social link services.
         *
         * @var array<string, array>
         */
        private $core_social_link_services_cache = array();
        /**
         * Supported image types.
         *
         * @var array<string>
         */
        private $supported_image_types = array('white', 'brand');
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content($block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Generates the social link content.
         *
         * @param array  $block The block data.
         * @param array  $parent_block_attrs The parent block attributes.
         * @param bool   $render_gap Whether to render a gap before the item.
         * @param string $gap_side The physical side used for the horizontal gap.
         * @return string The generated content.
         */
        private function generate_social_link_content($block, $parent_block_attrs, bool $render_gap = false, string $gap_side = 'left')
        {
        }
        /**
         * Gets the block wrapper.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string The block wrapper HTML.
         */
        private function get_block_wrapper($block_content, $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context)
        {
        }
        /**
         * Adjusts the block content.
         * Returns css classes and styles compatible with email clients.
         *
         * @param string            $block_content The block content.
         * @param array             $parsed_block The parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array The adjusted block content.
         */
        private function adjust_block_content($block_content, $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context)
        {
        }
        /**
         * 1) We need to remove padding because we render padding on wrapping table cell
         * 2) We also need to replace font-size to avoid clamp() because clamp() is not supported in many email clients.
         * The font size values is automatically converted to clamp() when WP site theme is configured to use fluid layouts.
         * Currently (WP 6.5), there is no way to disable this behavior.
         *
         * @param string $block_content Block content.
         */
        private function adjust_style_attribute(string $block_content): string
        {
        }
        /**
         * Gets the service icon URL.
         *
         * Default image type is 'white'.
         *
         * @param string $service The service name.
         * @param string $image_type The image type. e.g 'white', 'brand'.
         * @return string The service icon URL.
         */
        public function get_service_icon_url($service, $image_type = '')
        {
        }
        /**
         * Gets the service PNG URL.
         *
         * @param string $service The service name.
         * @param string $image_type The image type. e.g 'white', 'brand'.
         * @return string The service PNG URL.
         */
        public function get_service_png_url($service, $image_type = 'white')
        {
        }
        /**
         * Gets the service PNG path.
         *
         * @param string $service The service name.
         * @param string $image_type The image type. e.g 'white', 'brand'.
         * @return string The service PNG path.
         */
        public function get_service_png_path($service, $image_type = 'white')
        {
        }
    }
    /**
     * Renders a table block.
     */
    class Table extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Valid text alignment values.
         */
        private const VALID_TEXT_ALIGNMENTS = array('left', 'center', 'right');
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Process table content to ensure email client compatibility.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @param bool              $is_striped_table Whether this is a striped table.
         * @return string
         */
        private function process_table_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, bool $is_striped_table = false): string
        {
        }
        /**
         * Get custom border color from block attributes.
         *
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string|null Custom border color or null if not set.
         */
        private function get_custom_border_color(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): ?string
        {
        }
        /**
         * Get custom border width from block attributes.
         *
         * @param array $parsed_block Parsed block.
         * @return string|null Custom border width or null if not set.
         */
        private function get_custom_border_width(array $parsed_block): ?string
        {
        }
        /**
         * Get custom border style from block attributes.
         *
         * @param array $parsed_block Parsed block.
         * @return string Custom border style or 'solid' as default.
         */
        private function get_custom_border_style(array $parsed_block): string
        {
        }
        /**
         * Add thicker borders for table headers and footers when no custom border is set.
         *
         * @param \WP_HTML_Tag_Processor $html HTML tag processor.
         * @param string                 $base_styles Base cell styles.
         * @param string                 $border_color Border color.
         * @param string                 $current_section Current table section (thead, tbody, tfoot).
         * @param string|null            $custom_border_width Custom border width if set.
         * @return string Updated cell styles.
         */
        private function add_header_footer_borders(\WP_HTML_Tag_Processor $html, string $base_styles, string $border_color, string $current_section = '', ?string $custom_border_width = null): string
        {
        }
        /**
         * Get text alignment for a table cell.
         *
         * @param \WP_HTML_Tag_Processor $html HTML tag processor.
         * @param Rendering_Context      $rendering_context Rendering context.
         * @return string Text alignment value (left, center, right).
         */
        private function get_cell_text_alignment(\WP_HTML_Tag_Processor $html, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Check if table has fixed layout class.
         *
         * @param string $class_attr Class attribute string.
         * @return bool True if has-fixed-layout class is present.
         */
        private function has_fixed_layout(string $class_attr): bool
        {
        }
        /**
         * Extract table content and caption from figure wrapper if present.
         *
         * @param string $block_content Block content.
         * @return array Array with 'table' and 'caption' keys.
         */
        private function extract_table_and_caption_from_figure(string $block_content): array
        {
        }
        /**
         * Apply CSS styles directly to the table element.
         *
         * @param string $table_content Table HTML content.
         * @param string $styles CSS styles to apply.
         * @return string Table content with styles applied.
         */
        private function apply_styles_to_table_element(string $table_content, string $styles): string
        {
        }
        /**
         * Get default border widths for table element when individual border colors are present.
         *
         * @param string $existing_style Existing style attribute of the table element.
         * @return string CSS border width styles or empty string if not needed.
         */
        private function get_default_border_widths(string $existing_style): string
        {
        }
        /**
         * Add a CSS class to the table element.
         *
         * @param string $table_content Table HTML content.
         * @param string $class_name CSS class to add.
         * @return string Table content with class added.
         */
        private function add_class_to_table_element(string $table_content, string $class_name): string
        {
        }
        /**
         * Extract typography styles from CSS string for caption.
         *
         * @param string $css CSS string to extract typography from.
         * @return string Typography CSS for caption.
         */
        private function extract_typography_styles_for_caption(string $css): string
        {
        }
        /**
         * Check if the table has striped styling.
         *
         * @param string $block_content Block content.
         * @param array  $parsed_block Parsed block.
         * @return bool True if it's a striped table, false otherwise.
         */
        private function is_striped_table(string $block_content, array $parsed_block): bool
        {
        }
        /**
         * Validate if the content is a valid table HTML.
         *
         * @param string $content The content to validate.
         * @return bool True if it's a valid table, false otherwise.
         */
        private function is_valid_table_content(string $content): bool
        {
        }
    }
    /**
     * This renderer covers the core/paragraph, core/heading, core/preformatted and core/site-title blocks.
     */
    class Text extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        /**
         * Renders the block content.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Checks whether the content contains a personalization tag, e.g. <!--[woocommerce/customer-first-name]-->.
         *
         * @param string $block_content Block content.
         */
        private function has_personalization_tag(string $block_content): bool
        {
        }
        /**
         * 1) We need to remove padding because we render padding on wrapping table cell
         * 2) We also need to replace font-size to avoid clamp() because clamp() is not supported in many email clients.
         * The font size values is automatically converted to clamp() when WP site theme is configured to use fluid layouts.
         * Currently (WP 6.5), there is no way to disable this behavior.
         *
         * @param string $block_content Block content.
         */
        private function adjustStyleAttribute(string $block_content): string
        {
        }
    }
    /**
     * Video block renderer.
     * This renderer handles core/video blocks by reusing the cover block renderer
     * to show a thumbnail with a play button overlay.
     */
    class Video extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Cover
    {
        /**
         * Renders the video block content by transforming it into a cover block structure.
         * Shows the video poster/thumbnail with a play button overlay using the parent cover renderer.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Extract poster URL from block attributes.
         * Returns raw URL - escaping should happen at the final output context.
         *
         * @param array  $block_attrs Block attributes.
         * @param string $block_content Original block content (unused, kept for consistency).
         * @return string Poster URL or empty string.
         */
        private function extract_poster_url(array $block_attrs, string $block_content): string
        {
        }
        /**
         * Extract video URL from block content.
         *
         * @param string $block_content Block content HTML.
         * @return string Video URL or empty string.
         */
        private function extract_video_url(string $block_content): string
        {
        }
        /**
         * Transform a video block into a cover block structure.
         *
         * @param array  $video_block Original video block.
         * @param string $poster_url Poster URL to use as background.
         * @return array Cover block structure.
         */
        private function transform_to_cover_block(array $video_block, string $poster_url): array
        {
        }
        /**
         * Create the play button HTML with optional link.
         *
         * @param string $link_url Optional URL to link to.
         * @return string Play button HTML.
         */
        private function create_play_button_html(string $link_url = ''): string
        {
        }
        /**
         * Get the URL for the play button icon.
         *
         * @return string Play button icon URL.
         */
        private function get_play_icon_url(): string
        {
        }
        /**
         * Get the current post permalink with security validation.
         *
         * @return string Post permalink or empty string if invalid.
         */
        private function get_current_post_url(): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Integrations\Core {
    /**
     * Initializes the core blocks renderers.
     */
    class Initializer
    {
        /**
         * List of supported WordPress core blocks in the email editor.
         */
        const ALLOWED_BLOCK_TYPES = array('core/button', 'core/buttons', 'core/column', 'core/columns', 'core/embed', 'core/group', 'core/heading', 'core/image', 'core/list', 'core/list-item', 'core/paragraph', 'core/preformatted', 'core/quote', 'core/separator', 'core/spacer', 'core/social-link', 'core/social-links', 'core/site-logo', 'core/site-title', 'core/table');
        /**
         * List of blocks that only need rendering capabilities (not available in email editor).
         *
         * To add a new render-only block:
         * 1. Add the block name to this array
         * 2. Optionally create a specific renderer in the Renderer/Blocks directory
         * 3. Add the renderer case in the get_block_renderer method
         */
        const RENDER_ONLY_BLOCK_TYPES = array('core/gallery', 'core/media-text', 'core/audio', 'core/cover', 'core/video', 'core/post-title', 'core/post-template');
        /**
         * Cache renderers by block name.
         *
         * @var array<string, Abstract_Block_Renderer>
         */
        private array $renderers = array();
        /**
         * Whether hooks have already been registered.
         *
         * @var bool
         */
        private bool $initialized = false;
        /**
         * Initializes the core blocks renderers.
         */
        public function initialize(): void
        {
        }
        /**
         * Clear cached renderer instances so stateful renderers reset between emails.
         */
        public function reset_renderers(): void
        {
        }
        /**
         * Stop WordPress from adding loading, decoding, srcset and sizes to images in the email.
         *
         * Apple Mail never loads images marked loading="lazy".
         */
        public function disable_web_image_attributes(): void
        {
        }
        /**
         * Filter callback that gives WordPress no image attributes or srcset data to work with.
         *
         * @return array Empty array.
         */
        public function get_no_image_attributes(): array
        {
        }
        /**
         * Let WordPress add its image attributes again once the email has rendered.
         */
        public function restore_web_image_attributes(): void
        {
        }
        /**
         * Adjusts the editor's theme to add blocks specific settings for core blocks.
         *
         * @param \WP_Theme_JSON $editor_theme_json Editor theme JSON.
         */
        public function adjust_theme_json(\WP_Theme_JSON $editor_theme_json): \WP_Theme_JSON
        {
        }
        /**
         * Allow styles for the email editor.
         *
         * @param array|null $allowed_styles Allowed styles.
         */
        public function allow_styles(?array $allowed_styles): array
        {
        }
        /**
         * Configure block settings for email editor support and rendering.
         *
         * This method handles three types of blocks:
         * 1. Editor-available blocks: Set supports.email = true and render_email_callback
         * 2. Render-only blocks: Only set render_email_callback (not available in editor)
         * 3. Special blocks: Custom handling (e.g., core/post-content stateless renderer)
         *
         * @param array $settings Block settings.
         * @return array Modified block settings.
         */
        public function update_block_settings(array $settings): array
        {
        }
        /**
         * Returns the block content rendered by the block renderer.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block settings.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render_block(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Return an instance of Abstract_Block_Renderer by the block name.
         *
         * @param string $block_name Block name.
         * @return Abstract_Block_Renderer
         */
        private function get_block_renderer(string $block_name): \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Integrations\Utils {
    /**
     * This class should guarantee that our work with the DOMDocument is unified and safe.
     */
    class Dom_Document_Helper
    {
        /**
         * Instance of the DOMDocument.
         *
         * @var \DOMDocument
         */
        private \DOMDocument $dom;
        /**
         * Constructor.
         *
         * @param string $html_content The HTML content to load.
         */
        public function __construct(string $html_content)
        {
        }
        /**
         * Loads the given HTML content into the DOMDocument.
         *
         * @param string $html_content The HTML content to load.
         */
        private function load_html(string $html_content): void
        {
        }
        /**
         * Searches for the first appearance of the given tag name.
         *
         * @param string $tag_name The tag name to search for.
         */
        public function find_element(string $tag_name): ?\DOMElement
        {
        }
        /**
         * Returns every element matching the given tag name, in document order.
         *
         * @param string $tag_name The tag name to search for.
         * @return array<int, \DOMElement>
         */
        public function find_elements(string $tag_name): array
        {
        }
        /**
         * Returns the value of the given attribute from the given element.
         *
         * @param \DOMElement $element The element to get the attribute value from.
         * @param string      $attribute The attribute to get the value from.
         */
        public function get_attribute_value(\DOMElement $element, string $attribute): string
        {
        }
        /**
         * Searches for the first appearance of the given tag name and returns the value of specified attribute.
         *
         * @param string $tag_name The tag name to search for.
         * @param string $attribute The attribute to get the value from.
         */
        public function get_attribute_value_by_tag_name(string $tag_name, string $attribute): ?string
        {
        }
        /**
         * Returns the outer HTML of the given element.
         *
         * @param \DOMElement $element The element to get the outer HTML from.
         */
        public function get_outer_html(\DOMElement $element): string
        {
        }
        /**
         * Removes the given element from the document.
         *
         * A no-op when the element has already been detached (its parent is null), so removing the same
         * node twice — e.g. two images sharing one wrapper — is safe.
         *
         * @param \DOMElement $element The element to remove.
         */
        public function remove_element(\DOMElement $element): void
        {
        }
        /**
         * Serializes every top-level node of the loaded fragment back to HTML.
         *
         * The document is loaded with LIBXML_HTML_NOIMPLIED (no implicit html/body wrapper), so the
         * top-level nodes are the fragment's own roots. Useful for reading back what remains after
         * elements have been removed.
         *
         * @return string
         */
        public function get_root_html(): string
        {
        }
        /**
         * Returns the inner HTML of the given element.
         *
         * @param \DOMElement $element The element to get the inner HTML from.
         */
        public function get_element_inner_html(\DOMElement $element): string
        {
        }
    }
    /**
     * Helper class for HTML processing and manipulation.
     */
    class Html_Processing_Helper
    {
        /**
         * Clean CSS classes by removing background and border related classes.
         *
         * @param string $classes CSS classes to clean.
         * @return string Cleaned CSS classes.
         */
        public static function clean_css_classes(string $classes): string
        {
        }
        /**
         * Remove from an element the class names whose styles the renderer applies to the wrapping table cell.
         *
         * Background and border classes are resolved by the CSS inliner wherever they appear. The wrapping
         * cell keeps the block's original class list *and* receives the same styles inline, so leaving these
         * classes on the inner element paints them a second time. For an opaque color that is invisible, but
         * a translucent palette color composites over itself and renders as a visibly darker band inside the
         * cell's padding.
         *
         * @param \WP_HTML_Tag_Processor $html Tag processor positioned on the element to clean.
         */
        public static function remove_wrapper_handled_classes(\WP_HTML_Tag_Processor $html): void
        {
        }
        /**
         * Whether a single class name applies a background or border that the wrapping table cell already renders.
         *
         * @param string $class_name Class name to test.
         * @return bool True when the class should not stay on the inner element.
         */
        private static function is_wrapper_handled_class(string $class_name): bool
        {
        }
        /**
         * Parse an aspect ratio attribute value (e.g. "1", "1.5", "4/3") into a numeric width/height ratio.
         *
         * @param string $aspect_ratio Aspect ratio value.
         * @return float|null The ratio (width divided by height), or null when the value is invalid.
         */
        public static function parse_aspect_ratio(string $aspect_ratio): ?float
        {
        }
        /**
         * Get the height an aspect-ratio crop gives an image of the given width.
         *
         * @param int   $width Display width in px.
         * @param float $ratio_value Ratio from {@see self::parse_aspect_ratio()}.
         * @return int Height in px, at least 1 so a very wide ratio can't round down to nothing, or 0 when the width or ratio is unusable.
         */
        public static function get_crop_height(int $width, float $ratio_value): int
        {
        }
        /**
         * Check what a cropped-image-URL filter returned and escape it for output.
         *
         * A filter can return anything, so the crop counts only when it returned a different, non-empty
         * string. The comparison runs before escaping: get_attribute() decodes "&" and esc_url() re-encodes
         * it, so an escaped URL would never match a src with a multi-parameter query string.
         *
         * @param mixed  $filtered_url What the filter returned.
         * @param string $image_url The image's original, decoded src.
         * @return string The escaped cropped URL, or an empty string when the image wasn't cropped.
         */
        public static function get_server_cropped_url($filtered_url, string $image_url): string
        {
        }
        /**
         * Sanitize CSS value to prevent injection attacks.
         *
         * @param string $value CSS value to sanitize.
         * @return string Sanitized CSS value or empty string if invalid.
         */
        public static function sanitize_css_value(string $value): string
        {
        }
        /**
         * Sanitize dimension value to ensure it's a valid CSS dimension.
         *
         * Supports numeric values (converted to px) and standard CSS units.
         *
         * @param mixed $value The dimension value to sanitize.
         * @return string Sanitized dimension value or empty string if invalid.
         */
        public static function sanitize_dimension_value($value): string
        {
        }
        /**
         * Sanitize color value to ensure it's a valid color format.
         *
         * Supports hex colors, rgb/rgba, hsl/hsla, named colors, and CSS variables.
         *
         * @param string $color The color value to sanitize.
         * @return string Sanitized color value or safe default if invalid.
         */
        public static function sanitize_color(string $color): string
        {
        }
        /**
         * Normalize rel attribute by lowercasing, deduplicating tokens, and ensuring required tokens.
         *
         * @param string|null $rel_value Current rel attribute value.
         * @param bool        $require_security_tokens Whether to require noopener and noreferrer tokens.
         * @return string Normalized rel attribute value.
         */
        private static function normalize_rel_attribute(?string $rel_value, bool $require_security_tokens = false): string
        {
        }
        /**
         * Validate and sanitize specific caption attributes for security.
         *
         * @param \WP_HTML_Tag_Processor $html HTML tag processor.
         * @param string                 $attr_name Attribute name to validate.
         */
        public static function validate_caption_attribute(\WP_HTML_Tag_Processor $html, string $attr_name): void
        {
        }
        /**
         * Get list of safe CSS properties for typography and basic styling.
         *
         * @return array Array of safe CSS property names.
         */
        public static function get_safe_css_properties(): array
        {
        }
        /**
         * Get list of safe CSS properties for caption typography (excludes background properties).
         *
         * @return array Array of safe CSS property names for captions.
         */
        public static function get_caption_css_properties(): array
        {
        }
        /**
         * Validate HTML container attributes for security before content extraction.
         * This method checks if a container element (like figcaption, span) has safe attributes.
         *
         * @param string $container_html Full container HTML (e.g., <figcaption class="...">content</figcaption>).
         * @return bool True if container attributes are safe, false otherwise.
         */
        public static function validate_container_attributes(string $container_html): bool
        {
        }
        /**
         * Sanitize caption HTML to allow only specific tags and attributes.
         *
         * @param string $caption_html Raw caption HTML.
         * @return string Sanitized caption HTML.
         */
        public static function sanitize_caption_html(string $caption_html): string
        {
        }
        /**
         * Elements and attributes allowed in captions, in wp_kses() format.
         *
         * Attribute values are narrowed further by validate_caption_attribute().
         *
         * @return array<string, array<string, bool>> Allowed HTML for wp_kses().
         */
        private static function get_allowed_caption_html(): array
        {
        }
        /**
         * Sanitize image HTML while preserving necessary attributes for email rendering.
         *
         * @param string $image_html Raw image HTML.
         * @return string Sanitized image HTML.
         */
        public static function sanitize_image_html(string $image_html): string
        {
        }
        /**
         * Extract the first HTTP/HTTPS URL from a text string.
         *
         * @param string $text Text to search for URLs.
         * @return string Extracted URL or empty string if not found.
         */
        public static function extract_url_from_text(string $text): string
        {
        }
        /**
         * Sanitize inline styles for image elements - only allow safe properties for email rendering.
         *
         * @param string $style_value Raw style value.
         * @return string Sanitized style value.
         */
        private static function sanitize_image_styles(string $style_value): string
        {
        }
    }
    /**
     * This class should provide helper functions for the Social Links block.
     */
    class Social_Links_Helper
    {
        /**
         * Detects if the input color is whiteish.
         * This is a helper function to detect if the input color is white or white-ish colors when
         * provided an input color in format #ffffff or #fff.
         *
         * @param string $input_color The input color.
         * @return bool True if the color is whiteish, false otherwise.
         */
        public static function detect_whiteish_color($input_color)
        {
        }
        /**
         * Gets the brand color for a given service.
         *
         * From core: https://github.com/WordPress/gutenberg/blob/edbd36057d3d25b7140af9e90a2adcca02a9201c/packages/block-library/src/social-link/socials-without-bg.scss
         *
         * @param string $service_name The name of the service.
         * @return string The brand color for the service.
         */
        public static function get_service_brand_color($service_name)
        {
        }
        /**
         * Gets the default social link size.
         *
         * @return string The default social link size.
         */
        public static function get_default_social_link_size()
        {
        }
        /**
         * Gets the size option value for a given size.
         * Source: https://github.com/WordPress/gutenberg/blob/c7c09cfe16c78f9a949956e5d0088cd4c747bdca/packages/block-library/src/social-links/style.scss#L36-L56
         *
         * @param string $size The size.
         * @return string The size option value.
         */
        public static function get_social_link_size_option_value($size)
        {
        }
    }
    /**
     * This class should guarantee that our work with the DOMDocument is unified and safe.
     */
    class Styles_Helper
    {
        /**
         * Default empty styles block structure.
         *
         * @var array
         */
        public static $empty_block_styles = array('css' => '', 'declarations' => array(), 'classnames' => '');
        /**
         * Parse number value from a string.
         *
         * @param string|float|int $value String with value and unit or integer value.
         * @return float
         */
        public static function parse_value($value): float
        {
        }
        /**
         * Parse styles string to array.
         *
         * @param string $styles Styles string.
         * @return array
         */
        public static function parse_styles_to_array(string $styles): array
        {
        }
        /**
         * Whether a value is a literal color rather than a palette slug.
         *
         * Only a value a slug could never be counts: a complete hex value, or functional notation of any
         * name, since a slug contains neither `#` nor a bracket. A bare word is a slug, including one
         * that names a CSS color -- classic themes register those, and the email cannot see their color.
         *
         * @param string $value Value of a color block attribute.
         * @return bool
         */
        public static function is_color_literal(string $value): bool
        {
        }
        /**
         * Whether email clients can render a color value.
         *
         * Hex, a color keyword, and rgb() or hsl() with plain arguments are safe. Any other CSS function,
         * such as color-mix(), light-dark() or var(), is not: clients drop the whole declaration.
         *
         * @param mixed $color CSS color value. Untyped, because theme data arrives through filters.
         * @return bool
         */
        public static function is_email_safe_color($color): bool
        {
        }
        /**
         * Every color the palette defines, one entry per slug, highest priority origin first.
         *
         * `WP_Theme_JSON` layers origins so a later one wins, so they are read in reverse of that order.
         * One entry per slug matters because a lookup reads the first and the stylesheet's cascade reads
         * the last, which would give a block a different color by route. An entry needs a usable slug
         * and color to be kept, and an incomplete one does not claim its slug.
         *
         * @param array $settings Theme settings array, as `WP_Theme_JSON::get_settings()` returns it.
         * @return array Flat list of color definitions, one per slug, each with a usable slug and color.
         */
        public static function palette_definitions(array $settings): array
        {
        }
        /**
         * Resolve a color slug against the palette.
         *
         * Searches every origin, highest priority first: a slug the user defined in the email's own
         * global styles (`custom`) beats the theme's, which beats core's.
         *
         * A slug no origin defines returns an empty string, so callers omit the declaration and the
         * block keeps the surrounding color. A literal color passes through.
         *
         * @param array  $settings   Theme settings array, as `WP_Theme_JSON::get_settings()` returns it.
         * @param string $color_slug Color slug, or a literal color.
         * @return string The color value, or an empty string for a slug the palette does not define.
         */
        public static function resolve_color_from_palette(array $settings, string $color_slug): string
        {
        }
        /**
         * Get normalized block styles by translating color slugs to actual color values.
         *
         * This method handles the normalization of color-related attributes like backgroundColor,
         * textColor, borderColor, and linkColor by translating them from slugs to actual color values
         * using the rendering context.
         *
         * @param array             $block_attributes Block attributes containing color slugs.
         * @param Rendering_Context $rendering_context Rendering context for color translation.
         * @return array Normalized block styles with translated color values.
         */
        public static function get_normalized_block_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Wrapper for wp_style_engine_get_styles which ensures all values are returned.
         *
         * @param array $block_styles Array of block styles.
         * @param bool  $skip_convert_vars If true, --wp_preset--spacing--x type values will be left in the original var:preset:spacing:x format.
         * @return array {
         *     @type string   $css          A CSS ruleset or declarations block
         *                                  formatted to be placed in an HTML `style` attribute or tag.
         *     @type string[] $declarations An associative array of CSS definitions,
         *                                  e.g. `array( "$property" => "$value", "$property" => "$value" )`.
         *     @type string   $classnames   Classnames separated by a space.
         * }
         */
        public static function get_styles_from_block(array $block_styles, $skip_convert_vars = false)
        {
        }
        /**
         * Extend block styles with CSS declarations.
         *
         * @param array $block_styles WP_Style_Engine styles array (must contain 'declarations' and 'css' keys).
         * @param array $css_declarations An associative array of CSS definitions,
         *                                e.g. `array( "$property" => "$value", "$property" => "$value" )`.
         * @return array {
         *     @type string   $css          A CSS ruleset or declarations block
         *                                  formatted to be placed in an HTML `style` attribute or tag.
         *     @type string[] $declarations An associative array of CSS definitions,
         *                                  e.g. `array( "$property" => "$value", "$property" => "$value" )`.
         *     @type string   $classnames   Classnames separated by a space.
         * }
         */
        public static function extend_block_styles(array $block_styles, array $css_declarations)
        {
        }
        /**
         * Get block styles.
         *
         * @param array             $block_attributes   Block attributes.
         * @param Rendering_Context $rendering_context  Rendering context.
         * @param array             $properties         List of style properties to include. Supported values:
         *                                              'spacing', 'padding', 'margin',
         *                                              'border', 'border-width', 'border-style', 'border-radius', 'border-color',
         *                                              'background', 'background-color', 'color',
         *                                              'typography', 'font-size', 'font-family', 'font-weight', 'text-align'.
         * @return array {
         *     @type string   $css          A CSS ruleset or declarations block
         *                                  formatted to be placed in an HTML `style` attribute or tag.
         *     @type string[] $declarations An associative array of CSS definitions,
         *                                  e.g. `array( "$property" => "$value", "$property" => "$value" )`.
         *     @type string   $classnames   Classnames separated by a space.
         * }
         */
        public static function get_block_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, array $properties)
        {
        }
        /**
         * Convert a CSS value to a static px value for email clients.
         *
         * This is mostly for use in font size, spacing, etc.
         *
         * @param string $input The CSS value to convert.
         * @param bool   $use_fallback Whether to use the fallback value if the input is not a valid CSS value.
         * @param ?int   $base_font_size The base font size to use for conversion.
         * @return ?string The static pixel value (e.g., 30px).
         */
        public static function convert_to_px(string $input, bool $use_fallback = true, ?int $base_font_size = 16): ?string
        {
        }
        /**
         * Converts a font size to a plain px length that email clients read, flattening clamp().
         *
         * @param string $font_size Font size, such as 32px, 2rem or clamp(…).
         * @return string|null The px length, or null when the value isn't a single readable size.
         */
        public static function get_static_font_size(string $font_size): ?string
        {
        }
        /**
         * Remove the CSS unit from a string.
         *
         * @param string $input The string to remove the unit from.
         * @return string The string without the unit.
         */
        public static function remove_css_unit(string $input): string
        {
        }
        /**
         * Convert a CSS clamp() value to a static px value for email clients.
         *
         * @param string $clamp_str The clamp() CSS string (e.g., "clamp(30px, 5vw, 50px)").
         * @param string $strategy "min"|"max"|"avg" — which strategy to use.
         * @return ?string The static pixel value (e.g., 30px).
         */
        public static function clamp_to_static_px($clamp_str, $strategy = 'min'): ?string
        {
        }
    }
    /**
     * Helper class for generating table wrappers for email blocks.
     */
    class Table_Wrapper_Helper
    {
        /**
         * Default table attributes.
         *
         * @var array<string, string>
         */
        private const DEFAULT_TABLE_ATTRS = array('border' => '0', 'cellpadding' => '0', 'cellspacing' => '0', 'role' => 'presentation');
        /**
         * Render a table cell.
         *
         * @param string $content The content to wrap.
         * @param array  $cell_attrs Cell attributes.
         * @return string The generated table cell HTML.
         */
        public static function render_table_cell(string $content, array $cell_attrs = array()): string
        {
        }
        /**
         * Render an Outlook-specific table cell using conditional comments.
         *
         * @param string $content The content to wrap.
         * @param array  $cell_attrs Cell attributes.
         * @return string The generated table cell HTML with Outlook conditionals.
         */
        public static function render_outlook_table_cell(string $content, array $cell_attrs = array()): string
        {
        }
        /**
         * Render a table wrapper for email blocks.
         *
         * @param string $content The content to wrap (e.g., '{block_content}').
         * @param array  $table_attrs Table attributes to merge with defaults.
         * @param array  $cell_attrs Cell attributes.
         * @param array  $row_attrs Row attributes.
         * @param bool   $render_cell Whether to render the td wrapper (default true).
         * @return string The generated table wrapper HTML.
         */
        public static function render_table_wrapper(string $content, array $table_attrs = array(), array $cell_attrs = array(), array $row_attrs = array(), bool $render_cell = true): string
        {
        }
        /**
         * Render an Outlook-specific table wrapper using conditional comments.
         *
         * @param string $content The content to wrap (e.g., '{block_content}').
         * @param array  $table_attrs Table attributes to merge with defaults.
         * @param array  $cell_attrs Cell attributes.
         * @param array  $row_attrs Row attributes.
         * @param bool   $render_cell Whether to render the td wrapper (default true).
         * @return string The generated table wrapper HTML.
         */
        public static function render_outlook_table_wrapper(string $content, array $table_attrs = array(), array $cell_attrs = array(), array $row_attrs = array(), bool $render_cell = true): string
        {
        }
        /**
         * Build an HTML attributes string from an array.
         *
         * @param array<string, string> $attributes The attributes array.
         * @return string The attributes string.
         */
        private static function build_attributes_string(array $attributes): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks {
    /**
     * Shared functionality for block renderers.
     */
    abstract class Abstract_Product_Block_Renderer extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Block_Renderer
    {
        /**
         * Get product from block context.
         *
         * @param array $parsed_block Parsed block.
         * @return \WC_Product|null
         */
        protected function get_product_from_context(array $parsed_block): ?\WC_Product
        {
        }
    }
    /**
     * Renders the woocommerce/coupon-code block for email.
     *
     * For "existing" source, the block content passes through unchanged.
     * For "createNew" source, the placeholder (XXXX-XXXXXX-XXXX) is replaced
     * with a generated coupon code via the woocommerce_coupon_code_block_auto_generate filter.
     */
    class Coupon_Code extends \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
    {
        const COUPON_CODE_PLACEHOLDER = 'XXXX-XXXXXX-XXXX';
        /**
         * Render the coupon code block content for email.
         *
         * @param string            $block_content Block content from the standard WP render.
         * @param array             $parsed_block Parsed block data.
         * @param Rendering_Context $rendering_context Rendering context with email-specific data.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a WooCommerce product button block for email.
     */
    class Product_Button extends \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks\Abstract_Product_Block_Renderer
    {
        /**
         * Get styles for the wrapper element.
         *
         * @param array             $block_attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array
         */
        private function get_wrapper_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Get styles for the button link element.
         *
         * @param array             $block_attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array
         */
        private function get_button_styles(array $block_attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Render the product button block content for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a product collection block for email.
     */
    class Product_Collection extends \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks\Abstract_Product_Block_Renderer
    {
        /**
         * Default spacing between inner product elements (image, title, price).
         * This is a fixed value from the email editor's base theme.json, independent
         * of the site theme's blockGap, because the editor does not apply blockGap
         * between inner product elements.
         */
        private const INNER_BLOCK_SPACING = '8px';
        /**
         * Render the product collection block content for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render the product template block.
         *
         * @param array             $inner_block Inner block data.
         * @param \WP_Query         $query WP_Query object.
         * @param string            $collection_type Collection type identifier.
         * @param int               $columns Number of columns for the grid layout.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_product_template(array $inner_block, \WP_Query $query, string $collection_type, int $columns, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render product grid using HTML table structure for email compatibility.
         *
         * @param array             $products Array of WC_Product objects.
         * @param array             $inner_block Inner block data.
         * @param string            $collection_type Collection type identifier.
         * @param int               $columns Number of columns for the grid layout.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_product_grid(array $products, array $inner_block, string $collection_type, int $columns, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Render products in a two-column grid layout using HTML tables.
         *
         * @param array             $products Array of WC_Product objects.
         * @param array             $inner_block Inner block data.
         * @param string            $collection_type Collection type identifier.
         * @param Rendering_Context $rendering_context Rendering context.
         * @param string            $block_gap Block gap value from theme styles.
         * @return string
         */
        private function render_two_column_grid(array $products, array $inner_block, string $collection_type, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context, string $block_gap = '16px'): string
        {
        }
        /**
         * Render default product content when no inner blocks are present.
         *
         * @param \WC_Product|null $product Product object.
         * @param array            $template_block Inner block data.
         * @param string           $collection_type Collection type identifier.
         * @param int|null         $cell_width Optional cell width for multi-column layouts.
         * @return string
         */
        private function render_product_content(?\WC_Product $product, array $template_block, string $collection_type, ?int $cell_width = null): string
        {
        }
        /**
         * Prepare and execute a query for the Product Collection block using the original QueryBuilder.
         *
         * @param array             $parsed_block Parsed block data.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return WP_Query
         */
        private function prepare_and_execute_query(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): \WP_Query
        {
        }
        /**
         * Limit a post__in list to the allowed IDs.
         *
         * @param array|null $current_ids Current post__in list, or null when there is none.
         * @param array      $allowed_ids IDs the query may return.
         * @return array
         */
        private function restrict_post_ids(?array $current_ids, array $allowed_ids): array
        {
        }
        /**
         * Turn a list of IDs into a post__in value.
         *
         * @param array $ids Product IDs.
         * @return array
         */
        private function match_ids_or_nothing(array $ids): array
        {
        }
        /**
         * Check if all stock statuses are selected (meaning no filtering needed).
         *
         * @param array $stock_status Stock status values from block attributes.
         * @return bool
         */
        private function is_all_stock_statuses(array $stock_status): bool
        {
        }
        /**
         * Build tax query from taxQuery block attributes.
         *
         * @param array $tax_query_input Tax query input from block attributes.
         * @return array
         */
        private function build_tax_query(array $tax_query_input): array
        {
        }
        /**
         * Build attribute query from woocommerceAttributes block attributes.
         *
         * @param array $attributes Attribute filters from block attributes.
         * @return array
         */
        private function build_attribute_query(array $attributes): array
        {
        }
        /**
         * Get specific product IDs for collection types that need them (upsell, cross-sell, related, cart-contents).
         *
         * @param string            $collection Collection type.
         * @param array             $parsed_block Parsed block data.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array Array of product IDs or empty array.
         */
        private function get_collection_specific_product_ids(string $collection, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Get upsell product IDs.
         *
         * @param array $parsed_block Parsed block data.
         * @return array Array of upsell product IDs.
         */
        private function get_upsell_product_ids(array $parsed_block): array
        {
        }
        /**
         * Get cross-sell product IDs.
         *
         * @param array $parsed_block Parsed block data.
         * @return array Array of cross-sell product IDs.
         */
        private function get_cross_sell_product_ids(array $parsed_block): array
        {
        }
        /**
         * Get related product IDs.
         *
         * @param array $parsed_block Parsed block data.
         * @return array Array of related product IDs.
         */
        private function get_related_product_ids(array $parsed_block): array
        {
        }
        /**
         * Get product references for collections (handles different contexts).
         *
         * @param array $parsed_block Parsed block data.
         * @return array Array of product IDs or empty array.
         */
        private function get_product_references_for_collection(array $parsed_block): array
        {
        }
        /**
         * Get cart contents product IDs for email rendering.
         *
         * @param array             $parsed_block Parsed block data.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array Array of cart product IDs or sample products for preview.
         */
        private function get_cart_contents_product_ids(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Get cart product IDs from rendering context using user ID or email.
         *
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array Array of product IDs from the user's cart.
         */
        private function get_user_cart_product_ids_from_context(\Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Get sample product IDs for preview emails.
         * This ensures that preview emails show representative content even when the cart is empty.
         *
         * @return array Array of sample product IDs.
         */
        private function get_sample_product_ids_for_preview(): array
        {
        }
        /**
         * Render a no results message.
         *
         * @return string
         */
        private function render_no_results_message(): string
        {
        }
    }
    /**
     * Renders a WooCommerce product image block for email.
     */
    class Product_Image extends \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks\Abstract_Product_Block_Renderer
    {
        /**
         * Render the product image block content for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Process inner blocks (like sale badges) from block content.
         * Handles special positioning for email compatibility.
         *
         * @param array             $parsed_block Parsed block.
         * @param \WC_Product       $product Product object.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array Array with 'badges' and 'other_content' keys
         */
        private function process_inner_blocks(array $parsed_block, \WC_Product $product, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Render a sale badge with email-compatible overlay positioning.
         *
         * @param array             $badge_block Badge block data.
         * @param \WC_Product       $product Product object.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function render_overlay_badge(array $badge_block, \WC_Product $product, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Create overlay structure for email compatibility.
         * Uses Faux Absolute Position with badge-below fallback for better cross-client support.
         *
         * @param string           $image_html Image HTML.
         * @param string           $badges_html Badges HTML.
         * @param string           $other_content Other inner content.
         * @param string           $badge_alignment Badge alignment.
         * @param \WC_Product|null $product Product object for link.
         * @param bool             $show_product_link Whether to show product link.
         * @return string
         */
        private function create_overlay_structure(string $image_html, string $badges_html, string $other_content, string $badge_alignment, ?\WC_Product $product = null, bool $show_product_link = false): string
        {
        }
        /**
         * Extract image width from HTML for positioning calculations.
         *
         * @param string $image_html Image HTML.
         * @return float Image width in pixels.
         */
        private function extract_image_width(string $image_html): float
        {
        }
        /**
         * Extract image height from HTML for positioning calculations.
         *
         * @param string $image_html Image HTML.
         * @return float Image height in pixels.
         */
        private function extract_image_height(string $image_html): float
        {
        }
        /**
         * When the width is not set, it's important to get it for the image to be displayed correctly.
         * Based on the email Image renderer logic.
         *
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return array
         */
        private function add_image_size_when_missing(array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): array
        {
        }
        /**
         * Parse block attributes with defaults.
         *
         * @param array $attributes Block attributes.
         * @return array
         */
        private function parse_attributes(array $attributes): array
        {
        }
        /**
         * Get product image data.
         *
         * @param \WC_Product $product Product object.
         * @param array       $attributes Parsed attributes.
         * @return array|null
         */
        private function get_product_image_data(\WC_Product $product, array $attributes): ?array
        {
        }
        /**
         * Build email-compatible image HTML.
         *
         * @param array             $image_data Image data.
         * @param array             $attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function build_image_html(array $image_data, array $attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Wrap image with product link.
         *
         * @param string      $image_html Image HTML.
         * @param \WC_Product $product Product object.
         * @return string
         */
        private function wrap_with_link(string $image_html, \WC_Product $product): string
        {
        }
        /**
         * Apply email-compatible table wrapper (similar to Image renderer).
         *
         * @param string            $image_html Image HTML.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function apply_email_wrapper(string $image_html, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a WooCommerce product price block for email.
     */
    class Product_Price extends \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks\Abstract_Product_Block_Renderer
    {
        /**
         * Render the product price block content for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Generate clean price HTML from product data.
         *
         * @param \WC_Product       $product Product object.
         * @param array             $attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function generate_price_html(\WC_Product $product, array $attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Build price HTML completely from scratch based on product type.
         *
         * @param \WC_Product $product Product object.
         * @return string
         */
        private function build_price_from_scratch(\WC_Product $product): string
        {
        }
        /**
         * Build price HTML for simple products.
         *
         * @param \WC_Product $product Product object.
         * @return string
         */
        private function build_simple_product_price(\WC_Product $product): string
        {
        }
        /**
         * Build price HTML for variable products.
         * Uses the same logic as the editor: get_variation_price() methods.
         *
         * @param \WC_Product_Variable $product Variable product object.
         * @return string
         */
        private function build_variable_product_price(\WC_Product_Variable $product): string
        {
        }
        /**
         * Build price HTML for grouped products.
         *
         * @param \WC_Product_Grouped $product Grouped product object.
         * @return string
         */
        private function build_grouped_product_price(\WC_Product_Grouped $product): string
        {
        }
        /**
         * Format a regular price struck through, followed by the sale price.
         *
         * @param float $regular_price Regular price.
         * @param float $sale_price    Sale price.
         * @return string
         */
        private function format_sale_price(float $regular_price, float $sale_price): string
        {
        }
        /**
         * Format a single price.
         *
         * @param float $price Price.
         * @return string
         */
        private function format_price(float $price): string
        {
        }
        /**
         * Format a price range, or a single price when both ends are equal, as the shop does.
         *
         * @param float $min_price Lowest price.
         * @param float $max_price Highest price.
         * @return string
         */
        private function format_price_range(float $min_price, float $max_price): string
        {
        }
        /**
         * Apply email-compatible table wrapper.
         *
         * @param string            $price_html Price HTML.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function apply_email_wrapper(string $price_html, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
    /**
     * Renders a WooCommerce product sale badge block for email.
     */
    class Product_Sale_Badge extends \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Renderer\Blocks\Abstract_Product_Block_Renderer
    {
        /**
         * Render the product sale badge block content for email.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        protected function render_content(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Build email-compatible badge HTML.
         *
         * @param string            $sale_text Sale badge text.
         * @param array             $attributes Block attributes.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function build_badge_html(string $sale_text, array $attributes, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Get positioning styles based on alignment.
         *
         * @param string $align Alignment value.
         * @return array
         */
        private function get_position_style(string $align): array
        {
        }
        /**
         * Apply email-compatible table wrapper.
         *
         * @param string            $badge_html Badge HTML.
         * @param array             $parsed_block Parsed block.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        private function apply_email_wrapper(string $badge_html, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce {
    /**
     * Generates WooCommerce coupons at email send time for the coupon-code block.
     *
     * Hooks into the woocommerce_coupon_code_block_auto_generate filter to create
     * a WC_Coupon from block attributes. This provides baseline auto-generation
     * that works without any additional plugins (e.g. MailPoet).
     *
     * Integrators like MailPoet can hook the same filter at a higher priority
     * to add features like per-subscriber restriction or coupon persistence.
     */
    class Coupon_Code_Generator
    {
        /**
         * Maximum number of retries for generating a unique coupon code.
         */
        const MAX_CODE_RETRIES = 5;
        /**
         * Initialize the generator by registering the filter hook.
         */
        public function init(): void
        {
        }
        /**
         * Filter callback: checks the types of the filter's arguments, then generates a coupon.
         *
         * @param mixed $coupon_code       The coupon code (empty if not yet generated).
         * @param mixed $attrs             Block attributes.
         * @param mixed $rendering_context The rendering context.
         * @return string The coupon code, or empty string on failure.
         */
        public function filter_coupon_code($coupon_code, $attrs, $rendering_context): string
        {
        }
        /**
         * Generate a WooCommerce coupon from block attributes.
         *
         * @param string            $coupon_code       The coupon code (empty if not yet generated).
         * @param array             $attrs             Block attributes.
         * @param Rendering_Context $rendering_context The rendering context.
         * @return string The generated coupon code, or empty string on failure.
         */
        public function generate_coupon(string $coupon_code, array $attrs, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Parse and validate email restrictions string.
         *
         * @param mixed $raw Raw email restrictions value (comma-separated string).
         * @return array Array of valid email addresses.
         */
        private function parse_email_restrictions($raw): array
        {
        }
        /**
         * Validate discount type against WooCommerce's registered types.
         *
         * @param string $type The discount type to validate.
         * @return string A valid discount type.
         */
        private function validate_discount_type(string $type): string
        {
        }
        /**
         * Generate a unique random coupon code, retrying on collision.
         *
         * @return string A unique coupon code.
         * @throws \RuntimeException When a unique code cannot be generated after max retries.
         */
        private function generate_unique_code(): string
        {
        }
        /**
         * Generate a random coupon code in XXXX-XXXXXX-XXXX format.
         *
         * @return string
         */
        private function generate_random_code(): string
        {
        }
        /**
         * Extract integer IDs from an array of {id, title} objects.
         *
         * @param array $items Array of items with 'id' key.
         * @return array Array of integer IDs.
         */
        private function extract_ids(array $items): array
        {
        }
    }
    /**
     * Initializes the WooCommerce blocks renderers.
     */
    class Initializer
    {
        /**
         * List of supported WooCommerce blocks in the email editor.
         */
        const ALLOWED_BLOCK_TYPES = array('woocommerce/product-collection', 'woocommerce/product-image', 'woocommerce/product-price', 'woocommerce/product-button', 'woocommerce/product-sale-badge', 'woocommerce/coupon-code');
        /**
         * Cache renderers by block name.
         *
         * @var array<string, Abstract_Block_Renderer>
         */
        private array $renderers = array();
        /**
         * Set `supports.email = true` and configure render_email_callback for supported blocks.
         *
         * @param array $settings Block settings.
         * @return array
         */
        public function update_block_settings(array $settings): array
        {
        }
        /**
         * Returns the block content rendered by the block renderer.
         *
         * @param string            $block_content Block content.
         * @param array             $parsed_block Parsed block settings.
         * @param Rendering_Context $rendering_context Rendering context.
         * @return string
         */
        public function render_block(string $block_content, array $parsed_block, \Automattic\WooCommerce\EmailEditor\Engine\Renderer\ContentRenderer\Rendering_Context $rendering_context): string
        {
        }
        /**
         * Return an instance of Abstract_Block_Renderer by the block name.
         *
         * @param string $block_name Block name.
         * @return Abstract_Block_Renderer
         */
        private function get_block_renderer(string $block_name): \Automattic\WooCommerce\EmailEditor\Integrations\Core\Renderer\Blocks\Abstract_Block_Renderer
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Validator {
    /**
     * Represents abastract schema.
     */
    abstract class Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array();
        /**
         * Sets the schema as nullable.
         *
         * @return static
         */
        public function nullable()
        {
        }
        /**
         * Sets the schema as non-nullable.
         *
         * @return static
         */
        public function non_nullable()
        {
        }
        /**
         * Sets the schema as required.
         *
         * @return static
         */
        public function required()
        {
        }
        /**
         * Unsets the required property.
         *
         * @return static
         */
        public function optional()
        {
        }
        /**
         * Set the title of the schema.
         *
         * @param string $title Title.
         * @return static
         */
        public function title(string $title)
        {
        }
        /**
         * Set the description of the schema.
         *
         * @param string $description Description.
         * @return static
         */
        public function description(string $description)
        {
        }
        /**
         * Set the default value.
         *
         * @param mixed $default_value Default value.
         * @return static
         */
        public function default($default_value)
        {
        }
        /**
         * Set the field name and value.
         *
         * @param string $name Name of the field.
         * @param mixed  $value Value of the field.
         * @return static
         * @throws \Exception When the field name is reserved.
         */
        public function field(string $name, $value)
        {
        }
        /**
         * Returns the schema as an array.
         */
        public function to_array(): array
        {
        }
        /**
         * Returns the schema as a JSON string.
         *
         * @throws \Exception When the schema cannot be converted to JSON.
         */
        public function to_string(): string
        {
        }
        /**
         * Updates the schema property.
         *
         * @param string $name Property name.
         * @param mixed  $value Property value.
         * @return static
         */
        protected function update_schema_property(string $name, $value)
        {
        }
        /**
         * Unsets the schema property.
         *
         * @param string $name Property name.
         * @return static
         */
        protected function unset_schema_property(string $name)
        {
        }
        /**
         * Returns reserved keywords.
         *
         * @return string[]
         */
        protected function get_reserved_keywords(): array
        {
        }
        /**
         * Validates the regular expression pattern.
         *
         * @param string $pattern Regular expression pattern.
         * @throws \Exception When the pattern is invalid.
         */
        protected function validate_pattern(string $pattern): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Validator\Schema {
    /**
     * Represents a schema that allows a value to match any of the given schemas.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#oneof-and-anyof
     */
    class Any_Of_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array[]
         */
        protected $schema = array('anyOf' => array());
        /**
         * Any_Of_Schema constructor.
         *
         * @param Schema[] $schemas List of schemas.
         */
        public function __construct(array $schemas)
        {
        }
        /**
         * Returns the schema as an array.
         */
        public function nullable(): self
        {
        }
        /**
         * Returns the schema as an array.
         */
        public function non_nullable(): self
        {
        }
    }
    /**
     * Represents a schema for an array.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#arrays
     */
    class Array_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'array');
        /**
         * Sets the schema for the items in the array.
         *
         * @param Schema $schema Schema for the items in the array.
         */
        public function items(\Automattic\WooCommerce\EmailEditor\Validator\Schema $schema): self
        {
        }
        /**
         * Sets the minimum number of items in the array.
         *
         * @param int $value Minimum number of items in the array.
         */
        public function minItems(int $value): self
        {
        }
        /**
         * Sets the maximum number of items in the array.
         *
         * @param int $value Maximum number of items in the array.
         */
        public function maxItems(int $value): self
        {
        }
        /**
         * Sets the uniqueItems property to true.
         */
        public function uniqueItems(): self
        {
        }
    }
    /**
     * Represents a schema for a boolean.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#primitive-types
     */
    class Boolean_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'boolean');
    }
    /**
     * Represents a schema for an integer.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#numbers
     */
    class Integer_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'integer');
        /**
         * Sets the minimum value of the integer.
         *
         * @param int $value Minimum value of the integer.
         */
        public function minimum(int $value): self
        {
        }
        /**
         * Sets the exclusiveMinimum property to true.
         *
         * @param int $value Minimum value of the integer.
         */
        public function exclusiveMinimum(int $value): self
        {
        }
        /**
         * Sets the maximum value of the integer.
         *
         * @param int $value Maximum value of the integer.
         */
        public function maximum(int $value): self
        {
        }
        /**
         * Sets the exclusiveMaximum property to true.
         *
         * @param int $value Maximum value of the integer.
         */
        public function exclusiveMaximum(int $value): self
        {
        }
        /**
         * Sets the multipleOf property.
         *
         * @param int $value Multiple of the integer.
         */
        public function multipleOf(int $value): self
        {
        }
    }
    /**
     * Represents a schema for a null.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#primitive-types
     */
    class Null_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'null');
    }
    /**
     * Represents a schema for a number.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#numbers
     */
    class Number_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'number');
        /**
         * Sets the minimum value of the number.
         *
         * @param float $value Minimum value of the number.
         */
        public function minimum(float $value): self
        {
        }
        /**
         * Sets the exclusiveMinimum property to true.
         *
         * @param float $value Minimum value of the number.
         */
        public function exclusiveMinimum(float $value): self
        {
        }
        /**
         * Sets the maximum value of the number.
         *
         * @param float $value Maximum value of the number.
         */
        public function maximum(float $value): self
        {
        }
        /**
         * Sets the exclusiveMaximum property to true.
         *
         * @param float $value Maximum value of the number.
         */
        public function exclusiveMaximum(float $value): self
        {
        }
        /**
         * Sets the multipleOf property.
         *
         * @param float $value Multiple of the number.
         */
        public function multipleOf(float $value): self
        {
        }
    }
    /**
     * Represents a schema for an object.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#objects
     */
    class Object_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'object');
        /**
         * Set the required properties of the object.
         *
         * @param array<string, Schema> $properties Required properties.
         */
        public function properties(array $properties): self
        {
        }
        /**
         * Set the required properties of the object.
         *
         * @param Schema $schema Schema of the additional properties.
         */
        public function additionalProperties(\Automattic\WooCommerce\EmailEditor\Validator\Schema $schema): self
        {
        }
        /**
         * Disables additional properties.
         */
        public function disableAdditionalProperties(): self
        {
        }
        /**
         * Keys of $properties are regular expressions without leading/trailing delimiters.
         * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#patternproperties
         *
         * @param array<string, Schema> $properties Regular expressions and their schemas.
         */
        public function patternProperties(array $properties): self
        {
        }
        /**
         * Sets the minimum number of properties in the object.
         *
         * @param int $value Minimum number of properties in the object.
         */
        public function minProperties(int $value): self
        {
        }
        /**
         * Sets the maximum number of properties in the object.
         *
         * @param int $value Maximum number of properties in the object.
         */
        public function maxProperties(int $value): self
        {
        }
    }
    /**
     * Represents a schema that allows a value to match one of the given schemas.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#oneof-and-anyof
     */
    class One_Of_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('oneOf' => array());
        /**
         * One_Of_Schema constructor.
         *
         * @param Schema[] $schemas List of schemas.
         */
        public function __construct(array $schemas)
        {
        }
        /**
         * Sets the schema as nullable.
         */
        public function nullable(): self
        {
        }
        /**
         * Sets the schema as non-nullable.
         */
        public function non_nullable(): self
        {
        }
    }
    /**
     * Represents a schema for a string.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#strings
     */
    class String_Schema extends \Automattic\WooCommerce\EmailEditor\Validator\Schema
    {
        /**
         * Schema definition.
         *
         * @var array
         */
        protected $schema = array('type' => 'string');
        /**
         * Set minimum length of the string.
         *
         * @param int $value Minimum length.
         */
        public function minLength(int $value): self
        {
        }
        /**
         * Set maximum length of the string.
         *
         * @param int $value Maximum length.
         */
        public function maxLength(int $value): self
        {
        }
        /**
         * Parameter $pattern is a regular expression without leading/trailing delimiters.
         * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/#pattern
         *
         * @param string $pattern Regular expression pattern.
         */
        public function pattern(string $pattern): self
        {
        }
        /**
         * Set the format of the string according to DateTime.
         */
        public function formatDateTime(): self
        {
        }
        /**
         * Set the format of the string according to email.
         */
        public function formatEmail(): self
        {
        }
        /**
         * Set the format of the string according to Hex color.
         */
        public function formatHexColor(): self
        {
        }
        /**
         * Set the format of the string according to IP address.
         */
        public function formatIp(): self
        {
        }
        /**
         * Set the format of the string according to uri.
         */
        public function formatUri(): self
        {
        }
        /**
         * Set the format of the string according to uuid.
         */
        public function formatUuid(): self
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Validator {
    /**
     * Builder for creating schema objects.
     * See: https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/
     */
    class Builder
    {
        /**
         * Creates a schema for a string.
         */
        public static function string(): \Automattic\WooCommerce\EmailEditor\Validator\Schema\String_Schema
        {
        }
        /**
         * Creates a schema for a number.
         */
        public static function number(): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Number_Schema
        {
        }
        /**
         * Creates a schema for an integer.
         */
        public static function integer(): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Integer_Schema
        {
        }
        /**
         * Creates a schema for a boolean.
         */
        public static function boolean(): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Boolean_Schema
        {
        }
        /**
         * Creates a schema for null.
         */
        public static function null(): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Null_Schema
        {
        }
        /**
         * Creates a schema for an array.
         *
         * @param Schema|null $items Schema of the items in the array.
         */
        public static function array(?\Automattic\WooCommerce\EmailEditor\Validator\Schema $items = null): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Array_Schema
        {
        }
        /**
         * Creates a schema for an object.
         *
         * @param array<string, Schema>|null $properties Properties of the object.
         */
        public static function object(?array $properties = null): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Object_Schema
        {
        }
        /**
         * Creates a schema that allows a value to match one of the given schemas.
         *
         * @param Schema[] $schemas List of schemas.
         */
        public static function one_of(array $schemas): \Automattic\WooCommerce\EmailEditor\Validator\Schema\One_Of_Schema
        {
        }
        /**
         * Creates a schema that allows a value to match any of the given schemas.
         *
         * @param Schema[] $schemas List of schemas.
         */
        public static function any_of(array $schemas): \Automattic\WooCommerce\EmailEditor\Validator\Schema\Any_Of_Schema
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor {
    /**
     * Provides information for converting exceptions to HTTP responses.
     */
    interface HttpAwareException
    {
        public function getHttpStatusCode(): int;
    }
    /**
     * Frames all exceptions ("$e instanceof Automattic\WooCommerce\EmailEditor\Exception").
     */
    abstract class Exception extends \Exception
    {
        /** @var string[] */
        private $errors = [];
        final public function __construct(string $message = '', int $code = 0, ?\Throwable $previous = null)
        {
        }
        /** @return static */
        public static function create(?\Throwable $previous = null)
        {
        }
        /** @return static */
        public function withMessage(string $message)
        {
        }
        /** @return static */
        public function withCode(int $code)
        {
        }
        /**
         * @param string[] $errors
         * @return static
         */
        public function withErrors(array $errors)
        {
        }
        /** @return static */
        public function withError(string $id, string $error)
        {
        }
        /**
         * @return string[]
         */
        public function getErrors(): array
        {
        }
    }
    /**
     * USE: Generic runtime error. When possible, use a more specific exception instead.
     * API: 500 Server Error (not HTTP-aware)
     */
    class RuntimeException extends \Automattic\WooCommerce\EmailEditor\Exception
    {
    }
    /**
     * USE: When wrong data VALUE is received.
     * API: 400 Bad Request
     */
    class UnexpectedValueException extends \Automattic\WooCommerce\EmailEditor\RuntimeException implements \Automattic\WooCommerce\EmailEditor\HttpAwareException
    {
        public function getHttpStatusCode(): int
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor\Validator {
    /**
     * Exception thrown when validation fails.
     */
    class Validation_Exception extends \Automattic\WooCommerce\EmailEditor\UnexpectedValueException
    {
        /**
         * WP_Error instance.
         *
         * @var WP_Error
         */
        protected $wp_error;
        /**
         * Creates a new instance of the exception.
         *
         * @param WP_Error $wp_error WP_Error instance.
         */
        public static function create_from_wp_error(\WP_Error $wp_error): self
        {
        }
        /**
         * Returns the WP_Error instance.
         */
        public function get_wp_error(): \WP_Error
        {
        }
    }
    /**
     * Validates and sanitizes values based on a schema.
     */
    class Validator
    {
        /**
         * Strict validation & sanitization implementation.
         * It only coerces int to float (e.g. 5 to 5.0).
         *
         * @param Schema $schema The schema to validate against.
         * @param mixed  $value The value to validate.
         * @param string $param_name The parameter name.
         * @return mixed
         */
        public function validate(\Automattic\WooCommerce\EmailEditor\Validator\Schema $schema, $value, string $param_name = 'value')
        {
        }
        /**
         * Strict validation & sanitization implementation.
         * It only coerces int to float (e.g. 5 to 5.0).
         *
         * @param array  $schema The array must follow the format, which is returned from Schema::toArray().
         * @param mixed  $value The value to validate.
         * @param string $param_name The parameter name.
         * @return mixed
         * @throws Validation_Exception If the value does not match the schema.
         */
        public function validate_schema_array(array $schema, $value, string $param_name = 'value')
        {
        }
        /**
         * Mirrors rest_validate_value_from_schema() and rest_sanitize_value_from_schema().
         *
         * @param mixed  $value The value to validate.
         * @param array  $schema The schema to validate against.
         * @param string $param_name The parameter name.
         * @return mixed|WP_Error
         */
        private function validate_and_sanitize_value_from_schema($value, array $schema, string $param_name)
        {
        }
        /**
         * Mirrors rest_find_any_matching_schema().
         *
         * @param mixed  $value The value to validate.
         * @param array  $any_of_schema The schema to validate against.
         * @param string $param_name The parameter name.
         * @return mixed|WP_Error
         */
        private function validate_and_sanitize_any_of($value, array $any_of_schema, string $param_name)
        {
        }
        /**
         * Mirrors rest_find_one_matching_schema().
         *
         * @param mixed  $value The value to validate.
         * @param array  $one_of_schema The schema to validate against.
         * @param string $param_name The parameter name.
         * @return mixed|WP_Error
         */
        private function validate_and_sanitize_one_of($value, array $one_of_schema, string $param_name)
        {
        }
        /**
         * Returns a WP_Error for a type mismatch.
         *
         * @param string          $param The parameter name.
         * @param string|string[] $type The expected type.
         */
        private function get_type_error(string $param, $type): \WP_Error
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditor {
    /**
     * Bootstrap class for initializing the Email Editor functionality.
     */
    class Bootstrap
    {
        /**
         * Email editor instance.
         *
         * @var Email_Editor
         */
        private $email_editor;
        /**
         * Core email editor integration instance.
         *
         * @var CoreEmailEditorIntegration
         */
        private $core_email_editor_integration;
        /**
         * WooCommerce email editor integration instance.
         *
         * @var WooCommerceEmailEditorIntegration
         */
        private $woocommerce_email_editor_integration;
        /**
         * Constructor.
         *
         * @param Email_Editor                      $email_editor Email editor instance.
         * @param CoreEmailEditorIntegration        $core_email_editor_integration  Core email editor integration instance.
         * @param WooCommerceEmailEditorIntegration $woocommerce_email_editor_integration  WooCommerce email editor integration instance.
         */
        public function __construct(\Automattic\WooCommerce\EmailEditor\Engine\Email_Editor $email_editor, \Automattic\WooCommerce\EmailEditor\Integrations\Core\Initializer $core_email_editor_integration, \Automattic\WooCommerce\EmailEditor\Integrations\WooCommerce\Initializer $woocommerce_email_editor_integration)
        {
        }
        /**
         * Initialize the email editor functionality.
         */
        public function init(): void
        {
        }
        /**
         * Initialize the email editor.
         */
        public function initialize(): void
        {
        }
        /**
         * Setup email editor integrations.
         */
        public function setup_email_editor_integrations(): bool
        {
        }
    }
    /**
     * Class Container is a simple dependency injection container.
     *
     * @package Automattic\WooCommerce\EmailEditor
     */
    class Container
    {
        /**
         * A list of registered services
         *
         * @var array<string, callable> $services
         */
        protected array $services = array();
        /**
         * A list of created instances
         *
         * @var array<string, object> $instances
         */
        protected array $instances = array();
        /**
         * Prevents deserialization of this class to avoid callback replacement attacks.
         *
         * @param array $data The serialized data.
         * @return void
         * @throws \Exception Always throws an exception to prevent deserialization.
         */
        public function __unserialize(array $data): void
        {
        }
        /**
         * The method for registering a new service.
         *
         * @param string   $name     The name of the service.
         * @param callable $callback The callable that will be used to create the service.
         * @return void
         * @phpstan-template T of object
         * @phpstan-param class-string<T> $name
         */
        public function set(string $name, callable $callback): void
        {
        }
        /**
         * Method for getting a registered service.
         *
         * @param string $name The name of the service.
         * @return object The service instance.
         * @throws \Exception If the service is not found.
         * @phpstan-template T of object
         * @phpstan-param class-string<T> $name
         * @phpstan-return T
         */
        public function get(string $name): object
        {
        }
    }
    /**
     * Class for inlining CSS in HTML emails.
     */
    class Email_Css_Inliner implements \Automattic\WooCommerce\EmailEditor\Engine\Renderer\Css_Inliner
    {
        /**
         * The CSS inliner instance.
         *
         * Runtime type: Pelago\Emogrifier\CssInliner | Automattic\WooCommerce\Vendor\Pelago\Emogrifier\CssInliner
         * Both classes extend AbstractHtmlProcessor and implement:
         * - static fromHtml(string $html): static
         * - inlineCss(string $css = ''): self
         * - render(): string
         *
         * @var object|null
         */
        private $inliner;
        /**
         * Creates a new instance from HTML content.
         *
         * @param string $unprocessed_html The HTML content to process.
         * @return self
         */
        public function from_html(string $unprocessed_html): self
        {
        }
        /**
         * Inlines the provided CSS.
         *
         * @param string $css The CSS to inline.
         * @return self
         * @throws \LogicException If from_html() was not called first.
         */
        public function inline_css(string $css = ''): self
        {
        }
        /**
         * Renders the HTML with inlined CSS.
         *
         * @return string The processed HTML.
         * @throws \LogicException If from_html() was not called first.
         */
        public function render(): string
        {
        }
        /**
         * Get the inliner class.
         *
         * Returns the fully qualified class name for the available CSS inliner.
         * Runtime return type: 'Pelago\Emogrifier\CssInliner' | 'Automattic\WooCommerce\Vendor\Pelago\Emogrifier\CssInliner'
         *
         * @return string Fully qualified class name
         * @throws \Exception If the inliner class is not found.
         */
        private function get_inliner_class(): string
        {
        }
    }
    /**
     * Main package class.
     */
    class Email_Editor_Container
    {
        /**
         * Init method.
         *
         * @return void
         */
        public static function init()
        {
        }
        /**
         * Loads the DI container for the Email editor.
         *
         * @internal This uses the Blocks DI container. This container will be replaced
         * with a different compatible container.
         *
         * @param boolean $reset Used to reset the container to a fresh instance. Note: this means all dependencies will be reconstructed.
         * @return Container
         */
        public static function container($reset = false)
        {
        }
    }
    /**
     * Main package class.
     */
    class Package
    {
        /**
         * Version.
         *
         * @var string
         */
        const VERSION = '0.1.0';
        /**
         * Init the package.
         *
         * @return void
         */
        public static function init()
        {
        }
        /**
         * Return the version of the package.
         *
         * @return string
         */
        public static function get_version()
        {
        }
        /**
         * Return the path to the package.
         *
         * @return string
         */
        public static function get_path()
        {
        }
    }
    /**
     * USE: When an action is forbidden for given actor (although generally valid).
     * API: 403 Forbidden
     */
    class AccessDeniedException extends \Automattic\WooCommerce\EmailEditor\UnexpectedValueException implements \Automattic\WooCommerce\EmailEditor\HttpAwareException
    {
        public function getHttpStatusCode(): int
        {
        }
    }
    /**
     * USE: When the main resource we're interested in doesn't exist.
     * API: 404 Not Found
     */
    class NotFoundException extends \Automattic\WooCommerce\EmailEditor\UnexpectedValueException implements \Automattic\WooCommerce\EmailEditor\HttpAwareException
    {
        public function getHttpStatusCode(): int
        {
        }
    }
    /**
     * USE: When the main action produces conflict (i.e. duplicate key).
     * API: 409 Conflict
     */
    class ConflictException extends \Automattic\WooCommerce\EmailEditor\UnexpectedValueException implements \Automattic\WooCommerce\EmailEditor\HttpAwareException
    {
        public function getHttpStatusCode(): int
        {
        }
    }
    /**
     * USE: An application state that should not occur. Can be subclassed for feature-specific exceptions.
     * API: 500 Server Error (not HTTP-aware)
     */
    class InvalidStateException extends \Automattic\WooCommerce\EmailEditor\RuntimeException
    {
    }
    class NewsletterProcessingException extends \Automattic\WooCommerce\EmailEditor\Exception
    {
    }
}
namespace {
    /*
     * This file is part of the Symfony package.
     *
     * (c) Fabien Potencier <fabien@symfony.com>
     *
     * For the full copyright and license information, please view the LICENSE
     * file that was distributed with this source code.
     */
    #[\EmailEditorVendor_Attribute(\Attribute::TARGET_CLASS)]
    final class EmailEditorVendor_Attribute
    {
        public const TARGET_CLASS = 1;
        public const TARGET_FUNCTION = 2;
        public const TARGET_METHOD = 4;
        public const TARGET_PROPERTY = 8;
        public const TARGET_CLASS_CONSTANT = 16;
        public const TARGET_PARAMETER = 32;
        public const TARGET_ALL = 63;
        public const IS_REPEATABLE = 64;
        /** @var int */
        public $flags;
        public function __construct(int $flags = self::TARGET_ALL)
        {
        }
    }
    class EmailEditorVendor_PhpToken extends \Symfony\Polyfill\Php80\EmailEditorVendor_PhpToken
    {
    }
    interface EmailEditorVendor_Stringable
    {
        /**
         * @return string
         */
        public function __toString();
    }
    class EmailEditorVendor_UnhandledMatchError extends \Error
    {
    }
    class EmailEditorVendor_ValueError extends \Error
    {
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\Caching {
    /**
     * This cache caches string values with string keys. It is not PSR-6-compliant.
     *
     * Usage:
     *
     * ```php
     * $cache = new SimpleStringCache();
     * $cache->set($key, $value);
     * …
     * if ($cache->has($key) {
     *     $cachedValue = $cache->get($value);
     * }
     * ```
     *
     * @internal
     */
    final class SimpleStringCache
    {
        /**
         * @var array<string, string>
         */
        private $values = [];
        /**
         * Checks whether there is an entry stored for the given key.
         *
         * @param string $key the key to check; must not be empty
         *
         * @throws \InvalidArgumentException
         */
        public function has(string $key): bool
        {
        }
        /**
         * Returns the entry stored for the given key, and throws an exception if the value does not exist
         * (which helps keep the return type simple).
         *
         * @param string $key the key to of the item to retrieve; must not be empty
         *
         * @return string the retrieved value; may be empty
         *
         * @throws \BadMethodCallException
         */
        public function get(string $key): string
        {
        }
        /**
         * Sets or overwrites an entry.
         *
         * @param string $key the key to of the item to set; must not be empty
         * @param string $value the value to set; can be empty
         *
         * @throws \BadMethodCallException
         */
        public function set(string $key, string $value): void
        {
        }
        /**
         * @throws \InvalidArgumentException
         */
        private function assertNotEmptyKey(string $key): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\Css {
    /**
     * Parses and stores a CSS document from a string of CSS, and provides methods to obtain the CSS in parts or as data
     * structures.
     *
     * @internal
     */
    final class CssDocument
    {
        /**
         * @var SabberwormCssDocument
         */
        private $sabberwormCssDocument;
        /**
         * `@import` rules must precede all other types of rules, except `@charset` rules.  This property is used while
         * rendering at-rules to enforce that.
         *
         * @var bool
         */
        private $isImportRuleAllowed = true;
        /**
         * @param string $css
         * @param bool $debug
         *        If this is `true`, an exception will be thrown if invalid CSS is encountered.
         *        Otherwise the parser will try to do the best it can.
         */
        public function __construct(string $css, bool $debug)
        {
        }
        /**
         * Tests if a string of CSS appears to contain an at-rule with nested rules
         * (`@media`, `@supports`, `@keyframes`, `@document`,
         * the latter two additionally with vendor prefixes that may commonly be used).
         *
         * @see https://github.com/sabberworm/PHP-CSS-Parser/issues/127
         */
        private function hasNestedAtRule(string $css): bool
        {
        }
        /**
         * Collates the media query, selectors and declarations for individual rules from the parsed CSS, in order.
         *
         * @param array<array-key, string> $allowedMediaTypes
         *
         * @return list<StyleRule>
         */
        public function getStyleRulesData(array $allowedMediaTypes): array
        {
        }
        /**
         * Renders at-rules from the parsed CSS that are valid and not conditional group rules (i.e. not rules such as
         * `@media` which contain style rules whose data is returned by {@see getStyleRulesData}).  Also does not render
         * `@charset` rules; these are discarded (only UTF-8 is supported).
         *
         * @return string
         */
        public function renderNonConditionalAtRules(): string
        {
        }
        /**
         * @param CssAtRuleBlockList $rule
         * @param array<array-key, string> $allowedMediaTypes
         *
         * @return ?string
         *         If the nested at-rule is supported, it's opening declaration (e.g. "@media (max-width: 768px)") is
         *         returned; otherwise the return value is null.
         */
        private function getFilteredAtIdentifierAndRule(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\AtRuleBlockList $rule, array $allowedMediaTypes): ?string
        {
        }
        /**
         * Tests if a CSS rule is an at-rule that should be passed though and copied to a `<style>` element unmodified:
         * - `@charset` rules are discarded - only UTF-8 is supported - `false` is returned;
         * - `@import` rules are passed through only if they satisfy the specification ("user agents must ignore any
         *   '@import' rule that occurs inside a block or after any non-ignored statement other than an '@charset' or an
         *   '@import' rule");
         * - `@media` rules are processed separately to see if their nested rules apply - `false` is returned;
         * - `@font-face` rules are checked for validity - they must contain both a `src` and `font-family` property;
         * - other at-rules are assumed to be valid and treated as a black box - `true` is returned.
         *
         * @param CssRenderable $rule
         *
         * @return bool
         */
        private function isValidAtRuleToRender(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Renderable $rule): bool
        {
        }
    }
    /**
     * This class represents a CSS style rule, including selectors, a declaration block, and an optional containing at-rule.
     *
     * @internal
     */
    final class StyleRule
    {
        /**
         * @var DeclarationBlock
         */
        private $declarationBlock;
        /**
         * @var string
         */
        private $containingAtRule;
        /**
         * @param DeclarationBlock $declarationBlock
         * @param string $containingAtRule e.g. `@media screen and (max-width: 480px)`
         */
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\RuleSet\DeclarationBlock $declarationBlock, string $containingAtRule = '')
        {
        }
        /**
         * @return array<int, string> the selectors, e.g. `["h1", "p"]`
         */
        public function getSelectors(): array
        {
        }
        /**
         * @return string the CSS declarations, separated and followed by a semicolon, e.g., `color: red; height: 4px;`
         */
        public function getDeclarationAsText(): string
        {
        }
        /**
         * Checks whether the declaration block has at least one declaration.
         */
        public function hasAtLeastOneDeclaration(): bool
        {
        }
        /**
         * @returns string e.g. `@media screen and (max-width: 480px)`, or an empty string
         */
        public function getContainingAtRule(): string
        {
        }
        /**
         * Checks whether the containing at-rule is non-empty and has any non-whitespace characters.
         */
        public function hasContainingAtRule(): bool
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor {
    /**
     * Base class for HTML processor that e.g., can remove, add or modify nodes or attributes.
     *
     * The "vanilla" subclass is the HtmlNormalizer.
     */
    abstract class AbstractHtmlProcessor
    {
        /**
         * @var string
         */
        protected const DEFAULT_DOCUMENT_TYPE = '<!DOCTYPE html>';
        /**
         * @var string
         */
        protected const CONTENT_TYPE_META_TAG = '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
        /**
         * @var string Regular expression part to match tag names that PHP's DOMDocument implementation is not aware are
         *      self-closing. These are mostly HTML5 elements, but for completeness <command> (obsolete) and <keygen>
         *      (deprecated) are also included.
         *
         * @see https://bugs.php.net/bug.php?id=73175
         */
        protected const PHP_UNRECOGNIZED_VOID_TAGNAME_MATCHER = '(?:command|embed|keygen|source|track|wbr)';
        /**
         * Regular expression part to match tag names that may appear before the start of the `<body>` element.  A start tag
         * for any other element would implicitly start the `<body>` element due to tag omission rules.
         *
         * @var string
         */
        protected const TAGNAME_ALLOWED_BEFORE_BODY_MATCHER = '(?:html|head|base|command|link|meta|noscript|script|style|template|title)';
        /**
         * regular expression pattern to match an HTML comment, including delimiters and modifiers
         *
         * @var string
         */
        protected const HTML_COMMENT_PATTERN = '/<!--[^-]*+(?:-(?!->)[^-]*+)*+(?:-->|$)/';
        /**
         * regular expression pattern to match an HTML `<template>` element, including delimiters and modifiers
         *
         * @var string
         */
        protected const HTML_TEMPLATE_ELEMENT_PATTERN = '%<template[\s>][^<]*+(?:<(?!/template>)[^<]*+)*+(?:</template>|$)%i';
        /**
         * @var ?\DOMDocument
         */
        protected $domDocument = null;
        /**
         * @var ?\DOMXPath
         */
        private $xPath = null;
        /**
         * The constructor.
         *
         * Please use `::fromHtml` or `::fromDomDocument` instead.
         */
        private function __construct()
        {
        }
        /**
         * Builds a new instance from the given HTML.
         *
         * @param string $unprocessedHtml raw HTML, must be UTF-encoded, must not be empty
         *
         * @return static
         *
         * @throws \InvalidArgumentException if $unprocessedHtml is anything other than a non-empty string
         */
        public static function fromHtml(string $unprocessedHtml): self
        {
        }
        /**
         * Builds a new instance from the given DOM document.
         *
         * @param \DOMDocument $document a DOM document returned by getDomDocument() of another instance
         *
         * @return static
         */
        public static function fromDomDocument(\DOMDocument $document): self
        {
        }
        /**
         * Sets the HTML to process.
         *
         * @param string $html the HTML to process, must be UTF-8-encoded
         */
        private function setHtml(string $html): void
        {
        }
        /**
         * Provides access to the internal DOMDocument representation of the HTML in its current state.
         *
         * @return \DOMDocument
         *
         * @throws \UnexpectedValueException
         */
        public function getDomDocument(): \DOMDocument
        {
        }
        /**
         * @param \DOMDocument $domDocument
         */
        private function setDomDocument(\DOMDocument $domDocument): void
        {
        }
        /**
         * @return \DOMXPath
         *
         * @throws \UnexpectedValueException
         */
        protected function getXPath(): \DOMXPath
        {
        }
        /**
         * Renders the normalized and processed HTML.
         *
         * @return string
         */
        public function render(): string
        {
        }
        /**
         * Renders the content of the BODY element of the normalized and processed HTML.
         *
         * @return string
         */
        public function renderBodyContent(): string
        {
        }
        /**
         * Eliminates any invalid closing tags for void elements from the given HTML.
         *
         * @param string $html
         *
         * @return string
         */
        private function removeSelfClosingTagsClosingTags(string $html): string
        {
        }
        /**
         * Returns the HTML element.
         *
         * This method assumes that there always is an HTML element, throwing an exception otherwise.
         *
         * @throws \UnexpectedValueException
         */
        protected function getHtmlElement(): \DOMElement
        {
        }
        /**
         * Returns the BODY element.
         *
         * This method assumes that there always is a BODY element.
         *
         * @return \DOMElement
         *
         * @throws \RuntimeException
         */
        private function getBodyElement(): \DOMElement
        {
        }
        /**
         * Creates a DOM document from the given HTML and stores it in $this->domDocument.
         *
         * The DOM document will always have a BODY element and a document type.
         *
         * @param string $html
         */
        private function createUnifiedDomDocument(string $html): void
        {
        }
        /**
         * Creates a DOMDocument instance from the given HTML and stores it in $this->domDocument.
         *
         * @param string $html
         */
        private function createRawDomDocument(string $html): void
        {
        }
        /**
         * Returns the HTML with added document type, Content-Type meta tag, and self-closing slashes, if needed,
         * ensuring that the HTML will be good for creating a DOM document from it.
         *
         * @param string $html
         *
         * @return string the unified HTML
         */
        private function prepareHtmlForDomConversion(string $html): string
        {
        }
        /**
         * Makes sure that the passed HTML has a document type, with lowercase "html".
         *
         * @param string $html
         *
         * @return string HTML with document type
         */
        private function ensureDocumentType(string $html): string
        {
        }
        /**
         * Makes sure the document type in the passed HTML has lowercase "html".
         *
         * @param string $html
         *
         * @return string HTML with normalized document type
         */
        private function normalizeDocumentType(string $html): string
        {
        }
        /**
         * Adds a Content-Type meta tag for the charset.
         *
         * This method also ensures that there is a HEAD element.
         *
         * @param string $html
         *
         * @return string the HTML with the meta tag added
         */
        private function addContentTypeMetaTag(string $html): string
        {
        }
        /**
         * Tests whether the given HTML has a valid `Content-Type` metadata element within the `<head>` element.  Due to tag
         * omission rules, HTML parsers are expected to end the `<head>` element and start the `<body>` element upon
         * encountering a start tag for any element which is permitted only within the `<body>`.
         *
         * @param string $html
         *
         * @return bool
         */
        private function hasContentTypeMetaTagInHead(string $html): bool
        {
        }
        /**
         * Tests whether the `<head>` element ends within the given HTML.  Due to tag omission rules, HTML parsers are
         * expected to end the `<head>` element and start the `<body>` element upon encountering a start tag for any element
         * which is permitted only within the `<body>`.
         *
         * @param string $html
         *
         * @return bool
         *
         * @throws \RuntimeException
         */
        private function hasEndOfHeadElement(string $html): bool
        {
        }
        /**
         * Removes comments from the given HTML, including any which are unterminated, for which the remainder of the string
         * is removed.
         *
         * @param string $html
         *
         * @return string
         *
         * @throws \RuntimeException
         */
        private function removeHtmlComments(string $html): string
        {
        }
        /**
         * Removes `<template>` elements from the given HTML, including any without an end tag, for which the remainder of
         * the string is removed.
         *
         * @param string $html
         *
         * @return string
         *
         * @throws \RuntimeException
         */
        private function removeHtmlTemplateElements(string $html): string
        {
        }
        /**
         * Makes sure that any self-closing tags not recognized as such by PHP's DOMDocument implementation have a
         * self-closing slash.
         *
         * @param string $html
         *
         * @return string HTML with problematic tags converted.
         */
        private function ensurePhpUnrecognizedSelfClosingTagsAreXml(string $html): string
        {
        }
        /**
         * Checks that $this->domDocument has a BODY element and adds it if it is missing.
         *
         * @throws \UnexpectedValueException
         */
        private function ensureExistenceOfBodyElement(): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier {
    /**
     * This class provides functions for converting CSS styles into inline style attributes in your HTML code.
     */
    final class CssInliner extends \Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor\AbstractHtmlProcessor
    {
        /**
         * @var int
         */
        private const CACHE_KEY_SELECTOR = 0;
        /**
         * @var int
         */
        private const CACHE_KEY_COMBINED_STYLES = 1;
        /**
         * Regular expression component matching a static pseudo class in a selector, without the preceding ":",
         * for which the applicable elements can be determined (by converting the selector to an XPath expression).
         * (Contains alternation without a group and is intended to be placed within a capturing, non-capturing or lookahead
         * group, as appropriate for the usage context.)
         *
         * @var string
         */
        private const PSEUDO_CLASS_MATCHER = 'empty|(?:first|last|nth(?:-last)?+|only)-(?:child|of-type)|not\([[:ascii:]]*\)|root';
        /**
         * This regular expression componenet matches an `...of-type` pseudo class name, without the preceding ":".  These
         * pseudo-classes can currently online be inlined if they have an associated type in the selector expression.
         *
         * @var string
         */
        private const OF_TYPE_PSEUDO_CLASS_MATCHER = '(?:first|last|nth(?:-last)?+|only)-of-type';
        /**
         * regular expression component to match a selector combinator
         *
         * @var string
         */
        private const COMBINATOR_MATCHER = '(?:\s++|\s*+[>+~]\s*+)(?=[[:alpha:]_\-.#*:\[])';
        /**
         * options array key for `querySelectorAll`
         *
         * @var string
         */
        private const QSA_ALWAYS_THROW_PARSE_EXCEPTION = 'alwaysThrowParseException';
        /**
         * @var array<string, bool>
         */
        private $excludedSelectors = [];
        /**
         * @var array<non-empty-string, bool>
         */
        private $excludedCssSelectors = [];
        /**
         * @var array<string, bool>
         */
        private $allowedMediaTypes = ['all' => true, 'screen' => true, 'print' => true];
        /**
         * @var array{
         *         0: array<string, int>,
         *         1: array<string, string>
         *      }
         */
        private $caches = [self::CACHE_KEY_SELECTOR => [], self::CACHE_KEY_COMBINED_STYLES => []];
        /**
         * @var ?CssSelectorConverter
         */
        private $cssSelectorConverter = null;
        /**
         * the visited nodes with the XPath paths as array keys
         *
         * @var array<string, \DOMElement>
         */
        private $visitedNodes = [];
        /**
         * the styles to apply to the nodes with the XPath paths as array keys for the outer array
         * and the attribute names/values as key/value pairs for the inner array
         *
         * @var array<string, array<string, string>>
         */
        private $styleAttributesForNodes = [];
        /**
         * Determines whether the "style" attributes of tags in the the HTML passed to this class should be preserved.
         * If set to false, the value of the style attributes will be discarded.
         *
         * @var bool
         */
        private $isInlineStyleAttributesParsingEnabled = true;
        /**
         * Determines whether the `<style>` blocks in the HTML passed to this class should be parsed.
         *
         * If set to true, the `<style>` blocks will be removed from the HTML and their contents will be applied to the HTML
         * via inline styles.
         *
         * If set to false, the `<style>` blocks will be left as they are in the HTML.
         *
         * @var bool
         */
        private $isStyleBlocksParsingEnabled = true;
        /**
         * For calculating selector precedence order.
         * Keys are a regular expression part to match before a CSS name.
         * Values are a multiplier factor per match to weight specificity.
         *
         * @var array<string, int>
         */
        private $selectorPrecedenceMatchers = [
            // IDs: worth 10000
            '\#' => 10000,
            // classes, attributes, pseudo-classes (not pseudo-elements) except `:not`: worth 100
            '(?:\.|\[|(?<!:):(?!not\())' => 100,
            // elements (not attribute values or `:not`), pseudo-elements: worth 1
            '(?:(?<![="\':\w\-])|::)' => 1,
        ];
        /**
         * array of data describing CSS rules which apply to the document but cannot be inlined, in the format returned by
         * {@see collateCssRules}
         *
         * @var array<array-key, array{
         *          media: string,
         *          selector: string,
         *          hasUnmatchablePseudo: bool,
         *          declarationsBlock: string,
         *          line: int
         *      }>|null
         */
        private $matchingUninlinableCssRules = null;
        /**
         * Emogrifier will throw Exceptions when it encounters an error instead of silently ignoring them.
         *
         * @var bool
         */
        private $debug = false;
        /**
         * Inlines the given CSS into the existing HTML.
         *
         * @param string $css the CSS to inline, must be UTF-8-encoded
         *
         * @return $this
         *
         * @throws ParseException in debug mode, if an invalid selector is encountered
         * @throws \RuntimeException
         *         in debug mode, if an internal PCRE error occurs
         *         or `CssSelectorConverter::toXPath` returns an invalid XPath expression
         * @throws \UnexpectedValueException
         *         if a selector query result includes a node which is not a `DOMElement`
         */
        public function inlineCss(string $css = ''): self
        {
        }
        /**
         * Disables the parsing of inline styles.
         *
         * @return $this
         */
        public function disableInlineStyleAttributesParsing(): self
        {
        }
        /**
         * Disables the parsing of `<style>` blocks.
         *
         * @return $this
         */
        public function disableStyleBlocksParsing(): self
        {
        }
        /**
         * Marks a media query type to keep.
         *
         * @param string $mediaName the media type name, e.g., "braille"
         *
         * @return $this
         */
        public function addAllowedMediaType(string $mediaName): self
        {
        }
        /**
         * Drops a media query type from the allowed list.
         *
         * @param string $mediaName the tag name, e.g., "braille"
         *
         * @return $this
         */
        public function removeAllowedMediaType(string $mediaName): self
        {
        }
        /**
         * Adds a selector to exclude nodes from emogrification.
         *
         * Any nodes that match the selector will not have their style altered.
         *
         * @param string $selector the selector to exclude, e.g., ".editor"
         *
         * @return $this
         */
        public function addExcludedSelector(string $selector): self
        {
        }
        /**
         * No longer excludes the nodes matching this selector from emogrification.
         *
         * @param string $selector the selector to no longer exclude, e.g., ".editor"
         *
         * @return $this
         */
        public function removeExcludedSelector(string $selector): self
        {
        }
        /**
         * Adds a selector to exclude CSS selector from emogrification.
         *
         * @param non-empty-string $selector the selector to exclude, e.g., `.editor`
         *
         * @return $this
         */
        public function addExcludedCssSelector(string $selector): self
        {
        }
        /**
         * No longer excludes the CSS selector from emogrification.
         *
         * @param non-empty-string $selector the selector to no longer exclude, e.g., `.editor`
         *
         * @return $this
         */
        public function removeExcludedCssSelector(string $selector): self
        {
        }
        /**
         * Sets the debug mode.
         *
         * @param bool $debug set to true to enable debug mode
         *
         * @return $this
         */
        public function setDebug(bool $debug): self
        {
        }
        /**
         * Gets the array of selectors present in the CSS provided to `inlineCss()` for which the declarations could not be
         * applied as inline styles, but which may affect elements in the HTML.  The relevant CSS will have been placed in a
         * `<style>` element.  The selectors may include those used within `@media` rules or those involving dynamic
         * pseudo-classes (such as `:hover`) or pseudo-elements (such as `::after`).
         *
         * @return array<array-key, string>
         *
         * @throws \BadMethodCallException if `inlineCss` has not been called first
         */
        public function getMatchingUninlinableSelectors(): array
        {
        }
        /**
         * @return array<array-key, array{
         *             media: string,
         *             selector: string,
         *             hasUnmatchablePseudo: bool,
         *             declarationsBlock: string,
         *             line: int
         *         }>
         *
         * @throws \BadMethodCallException if `inlineCss` has not been called first
         */
        private function getMatchingUninlinableCssRules(): array
        {
        }
        /**
         * Clears all caches.
         */
        private function clearAllCaches(): void
        {
        }
        /**
         * Purges the visited nodes.
         */
        private function purgeVisitedNodes(): void
        {
        }
        /**
         * Parses the document and normalizes all existing CSS attributes.
         * This changes 'DISPLAY: none' to 'display: none'.
         * We wouldn't have to do this if DOMXPath supported XPath 2.0.
         * Also stores a reference of nodes with existing inline styles so we don't overwrite them.
         */
        private function normalizeStyleAttributesOfAllNodes(): void
        {
        }
        /**
         * Returns a list with all DOM nodes that have a style attribute.
         *
         * @return \DOMNodeList
         *
         * @throws \RuntimeException
         */
        private function getAllNodesWithStyleAttribute(): \DOMNodeList
        {
        }
        /**
         * Normalizes the value of the "style" attribute and saves it.
         *
         * @param \DOMElement $node
         */
        private function normalizeStyleAttributes(\DOMElement $node): void
        {
        }
        /**
         * Returns CSS content.
         *
         * @return string
         */
        private function getCssFromAllStyleNodes(): string
        {
        }
        /**
         * Find the nodes that are not to be emogrified.
         *
         * @return list<\DOMElement>
         *
         * @throws ParseException in debug mode, if an invalid selector is encountered
         * @throws \RuntimeException in debug mode, if `CssSelectorConverter::toXPath` returns an invalid XPath expression
         * @throws \UnexpectedValueException if the selector query result includes a node which is not a `DOMElement`
         */
        private function getNodesToExclude(): array
        {
        }
        /**
         * @param array{}|array{alwaysThrowParseException: bool} $options
         *        This is an array of option values to control behaviour:
         *        - `QSA_ALWAYS_THROW_PARSE_EXCEPTION` - `bool` - throw any `ParseException` regardless of debug setting.
         *
         * @return \DOMNodeList<\DOMNode> the HTML elements that match the provided CSS `$selectors`
         *
         * @throws ParseException
         *         in debug mode (or with `QSA_ALWAYS_THROW_PARSE_EXCEPTION` option), if an invalid selector is encountered
         * @throws \RuntimeException in debug mode, if `CssSelectorConverter::toXPath` returns an invalid XPath expression
         */
        private function querySelectorAll(string $selectors, array $options = []): \DOMNodeList
        {
        }
        /**
         * @throws \UnexpectedValueException if `$node` is not a `DOMElement`
         */
        private function ensureNodeIsElement(\DOMNode $node): \DOMElement
        {
        }
        /**
         * @return CssSelectorConverter
         */
        private function getCssSelectorConverter(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\CssSelectorConverter
        {
        }
        /**
         * Collates the individual rules from a `CssDocument` object.
         *
         * @param CssDocument $parsedCss
         *
         * @return array<string, array<array-key, array{
         *           media: string,
         *           selector: string,
         *           hasUnmatchablePseudo: bool,
         *           declarationsBlock: string,
         *           line: int
         *         }>>
         *         This 2-entry array has the key "inlinable" containing rules which can be inlined as `style` attributes
         *         and the key "uninlinable" containing rules which cannot.  Each value is an array of sub-arrays with the
         *         following keys:
         *         - "media" (the media query string, e.g. "@media screen and (max-width: 480px)",
         *           or an empty string if not from a `@media` rule);
         *         - "selector" (the CSS selector, e.g., "*" or "header h1");
         *         - "hasUnmatchablePseudo" (`true` if that selector contains pseudo-elements or dynamic pseudo-classes such
         *           that the declarations cannot be applied inline);
         *         - "declarationsBlock" (the semicolon-separated CSS declarations for that selector,
         *           e.g., `color: red; height: 4px;`);
         *         - "line" (the line number, e.g. 42).
         */
        private function collateCssRules(\Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\Css\CssDocument $parsedCss): array
        {
        }
        /**
         * Tests if a selector contains a pseudo-class which would mean it cannot be converted to an XPath expression for
         * inlining CSS declarations.
         *
         * Any pseudo class that does not match {@see PSEUDO_CLASS_MATCHER} cannot be converted.  Additionally, `...of-type`
         * pseudo-classes cannot be converted if they are not associated with a type selector.
         *
         * @param string $selector
         *
         * @return bool
         */
        private function hasUnsupportedPseudoClass(string $selector): bool
        {
        }
        /**
         * Tests if part of a selector contains an `...of-type` pseudo-class such that it cannot be converted to an XPath
         * expression.
         *
         * @param string $selectorPart part of a selector which has been split up at combinators
         *
         * @return bool `true` if the selector part does not have a type but does have an `...of-type` pseudo-class
         */
        private function selectorPartHasUnsupportedOfTypePseudoClass(string $selectorPart): bool
        {
        }
        /**
         * @param array{selector: string, line: int, ...} $first
         * @param array{selector: string, line: int, ...} $second
         *
         * @return int
         */
        private function sortBySelectorPrecedence(array $first, array $second): int
        {
        }
        /**
         * @param string $selector
         *
         * @return int
         */
        private function getCssSelectorPrecedence(string $selector): int
        {
        }
        /**
         * Copies $cssRule into the style attribute of $node.
         *
         * Note: This method does not check whether $cssRule matches $node.
         *
         * @param \DOMElement $node
         * @param array{
         *            media: string,
         *            selector: string,
         *            hasUnmatchablePseudo: bool,
         *            declarationsBlock: string,
         *            line: int
         *        } $cssRule
         */
        private function copyInlinableCssToStyleAttribute(\DOMElement $node, array $cssRule): void
        {
        }
        /**
         * This method merges old or existing name/value array with new name/value array
         * and then generates a string of the combined style suitable for placing inline.
         * This becomes the single point for CSS string generation allowing for consistent
         * CSS output no matter where the CSS originally came from.
         *
         * @param array<string, string> $oldStyles
         * @param array<string, string> $newStyles
         *
         * @return string
         *
         * @throws \UnexpectedValueException if an empty property name is encountered (which should not happen)
         */
        private function generateStyleStringFromDeclarationsArrays(array $oldStyles, array $newStyles): string
        {
        }
        /**
         * Checks whether $attributeValue is marked as !important.
         *
         * @param string $attributeValue
         *
         * @return bool
         */
        private function attributeValueIsImportant(string $attributeValue): bool
        {
        }
        /**
         * Merges styles from styles attributes and style nodes and applies them to the attribute nodes
         */
        private function fillStyleAttributesWithMergedStyles(): void
        {
        }
        /**
         * Searches for all nodes with a style attribute and removes the "!important" annotations out of
         * the inline style declarations, eventually by rearranging declarations.
         *
         * @throws \RuntimeException
         */
        private function removeImportantAnnotationFromAllInlineStyles(): void
        {
        }
        /**
         * Removes the "!important" annotations out of the inline style declarations,
         * eventually by rearranging declarations.
         * Rearranging needed when !important shorthand properties are followed by some of their
         * not !important expanded-version properties.
         * For example "font: 12px serif !important; font-size: 13px;" must be reordered
         * to "font-size: 13px; font: 12px serif;" in order to remain correct.
         *
         * @param \DOMElement $node
         *
         * @throws \RuntimeException
         */
        private function removeImportantAnnotationFromNodeInlineStyle(\DOMElement $node): void
        {
        }
        /**
         * Generates a CSS style string suitable to be used inline from the $styleDeclarations property => value array.
         *
         * @param array<string, string> $styleDeclarations
         *
         * @return string
         */
        private function generateStyleStringFromSingleDeclarationsArray(array $styleDeclarations): string
        {
        }
        /**
         * Determines which of `$cssRules` actually apply to `$this->domDocument`, and sets them in
         * `$this->matchingUninlinableCssRules`.
         *
         * @param array<array-key, array{
         *            media: string,
         *            selector: string,
         *            hasUnmatchablePseudo: bool,
         *            declarationsBlock: string,
         *            line: int
         *        }> $cssRules
         *        the "uninlinable" array of CSS rules returned by `collateCssRules`
         */
        private function determineMatchingUninlinableCssRules(array $cssRules): void
        {
        }
        /**
         * Checks whether there is at least one matching element for the CSS selector contained in the `selector` element
         * of the provided CSS rule.
         *
         * Any dynamic pseudo-classes will be assumed to apply. If the selector matches a pseudo-element,
         * it will test for a match with its originating element.
         *
         * @param array{
         *            media: string,
         *            selector: string,
         *            hasUnmatchablePseudo: bool,
         *            declarationsBlock: string,
         *            line: int
         *        } $cssRule
         *
         * @return bool
         *
         * @throws ParseException
         */
        private function existsMatchForSelectorInCssRule(array $cssRule): bool
        {
        }
        /**
         * Checks whether there is at least one matching element for $cssSelector.
         * When not in debug mode, it returns true also for invalid selectors (because they may be valid,
         * just not implemented/recognized yet by Emogrifier).
         *
         * @param string $cssSelector
         *
         * @return bool
         *
         * @throws ParseException in debug mode, if an invalid selector is encountered
         * @throws \RuntimeException in debug mode, if `CssSelectorConverter::toXPath` returns an invalid XPath expression
         */
        private function existsMatchForCssSelector(string $cssSelector): bool
        {
        }
        /**
         * Removes pseudo-elements and dynamic pseudo-classes from a CSS selector, replacing them with "*" if necessary.
         * If such a pseudo-component is within the argument of `:not`, the entire `:not` component is removed or replaced.
         *
         * @param string $selector
         *
         * @return string
         *         selector which will match the relevant DOM elements if the pseudo-classes are assumed to apply, or in the
         *         case of pseudo-elements will match their originating element
         */
        private function removeUnmatchablePseudoComponents(string $selector): string
        {
        }
        /**
         * Helps `removeUnmatchablePseudoComponents()` replace or remove a selector `:not(...)` component if its argument
         * contains pseudo-elements or dynamic pseudo-classes.
         *
         * @param array<array-key, string> $matches array of elements matched by the regular expression
         *
         * @return string
         *         the full match if there were no unmatchable pseudo components within; otherwise, any preceding combinator
         *         followed by "*", or an empty string if there was no preceding combinator
         */
        private function replaceUnmatchableNotComponent(array $matches): string
        {
        }
        /**
         * Removes components from a CSS selector, replacing them with "*" if necessary.
         *
         * @param string $matcher regular expression part to match the components to remove
         * @param string $selector
         *
         * @return string
         *         selector which will match the relevant DOM elements if the removed components are assumed to apply (or in
         *         the case of pseudo-elements will match their originating element)
         */
        private function removeSelectorComponents(string $matcher, string $selector): string
        {
        }
        /**
         * Removes any `...-of-type` pseudo-classes from part of a CSS selector, if it does not have a type, replacing them
         * with "*" if necessary.
         *
         * @param string $selectorPart part of a selector which has been split up at combinators
         *
         * @return string
         *         selector part which will match the relevant DOM elements if the pseudo-classes are assumed to apply
         */
        private function removeUnsupportedOfTypePseudoClasses(string $selectorPart): string
        {
        }
        /**
         * Applies `$this->matchingUninlinableCssRules` to `$this->domDocument` by placing them as CSS in a `<style>`
         * element.
         * If there are no uninlinable CSS rules to copy there, a `<style>` element will be created containing only the
         * applicable at-rules from `$parsedCss`.
         * If there are none of either, an empty `<style>` element will not be created.
         *
         * @param CssDocument $parsedCss
         *        This may contain various at-rules whose content `CssInliner` does not currently attempt to inline or
         *        process in any other way, such as `@import`, `@font-face`, `@keyframes`, etc., and which should precede
         *        the processed but found-to-be-uninlinable CSS placed in the `<style>` element.
         *        Note that `CssInliner` processes `@media` rules so that they can be ordered correctly with respect to
         *        other uninlinable rules; these will not be duplicated from `$parsedCss`.
         */
        private function copyUninlinableCssToStyleNode(\Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\Css\CssDocument $parsedCss): void
        {
        }
        /**
         * Adds a style element with $css to $this->domDocument.
         *
         * This method is protected to allow overriding.
         *
         * @see https://github.com/MyIntervals/emogrifier/issues/103
         *
         * @param string $css
         */
        protected function addStyleElementToDocument(string $css): void
        {
        }
        /**
         * Returns the HEAD element.
         *
         * This method assumes that there always is a HEAD element.
         *
         * @return \DOMElement
         *
         * @throws \UnexpectedValueException
         */
        private function getHeadElement(): \DOMElement
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor {
    /**
     * This HtmlProcessor can convert style HTML attributes to the corresponding other visual HTML attributes,
     * e.g. it converts style="width: 100px" to width="100".
     *
     * It will only add attributes, but leaves the style attribute untouched.
     *
     * To trigger the conversion, call the convertCssToVisualAttributes method.
     */
    final class CssToAttributeConverter extends \Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor\AbstractHtmlProcessor
    {
        /**
         * This multi-level array contains simple mappings of CSS properties to
         * HTML attributes. If a mapping only applies to certain HTML nodes or
         * only for certain values, the mapping is an object with an allowlist
         * of nodes and values.
         *
         * @var array<string, array{attribute: string, nodes?: array<int, string>, values?: array<int, string>}>
         */
        private $cssToHtmlMap = ['background-color' => ['attribute' => 'bgcolor'], 'text-align' => ['attribute' => 'align', 'nodes' => ['p', 'div', 'td', 'th'], 'values' => ['left', 'right', 'center', 'justify']], 'float' => ['attribute' => 'align', 'nodes' => ['table', 'img'], 'values' => ['left', 'right']], 'border-spacing' => ['attribute' => 'cellspacing', 'nodes' => ['table']]];
        /**
         * Maps the CSS from the style nodes to visual HTML attributes.
         *
         * @return $this
         */
        public function convertCssToVisualAttributes(): self
        {
        }
        /**
         * Returns a list with all DOM nodes that have a style attribute.
         *
         * @return \DOMNodeList
         */
        private function getAllNodesWithStyleAttribute(): \DOMNodeList
        {
        }
        /**
         * Applies $styles to $node.
         *
         * This method maps CSS styles to HTML attributes and adds those to the
         * node.
         *
         * @param array<string, string> $styles the new CSS styles taken from the global styles to be applied to this node
         * @param \DOMElement $node node to apply styles to
         */
        private function mapCssToHtmlAttributes(array $styles, \DOMElement $node): void
        {
        }
        /**
         * Tries to apply the CSS style to $node as an attribute.
         *
         * This method maps a CSS rule to HTML attributes and adds those to the node.
         *
         * @param string $property the name of the CSS property to map
         * @param string $value the value of the style rule to map
         * @param \DOMElement $node node to apply styles to
         */
        private function mapCssToHtmlAttribute(string $property, string $value, \DOMElement $node): void
        {
        }
        /**
         * Looks up the CSS property in the mapping table and maps it if it matches the conditions.
         *
         * @param string $property the name of the CSS property to map
         * @param string $value the value of the style rule to map
         * @param \DOMElement $node node to apply styles to
         *
         * @return bool true if the property can be mapped using the simple mapping table
         */
        private function mapSimpleCssProperty(string $property, string $value, \DOMElement $node): bool
        {
        }
        /**
         * Maps CSS properties that need special transformation to an HTML attribute.
         *
         * @param string $property the name of the CSS property to map
         * @param string $value the value of the style rule to map
         * @param \DOMElement $node node to apply styles to
         */
        private function mapComplexCssProperty(string $property, string $value, \DOMElement $node): void
        {
        }
        /**
         * @param \DOMElement $node node to apply styles to
         * @param string $value the value of the style rule to map
         */
        private function mapBackgroundProperty(\DOMElement $node, string $value): void
        {
        }
        /**
         * @param \DOMElement $node node to apply styles to
         * @param string $value the value of the style rule to map
         * @param string $property the name of the CSS property to map
         */
        private function mapWidthOrHeightProperty(\DOMElement $node, string $value, string $property): void
        {
        }
        /**
         * @param \DOMElement $node node to apply styles to
         * @param string $value the value of the style rule to map
         */
        private function mapMarginProperty(\DOMElement $node, string $value): void
        {
        }
        /**
         * @param \DOMElement $node node to apply styles to
         * @param string $value the value of the style rule to map
         */
        private function mapBorderProperty(\DOMElement $node, string $value): void
        {
        }
        /**
         * @param \DOMElement $node
         *
         * @return bool
         */
        private function isTableOrImageNode(\DOMElement $node): bool
        {
        }
        /**
         * Parses a shorthand CSS value and splits it into individual values.  For example: `padding: 0 auto;` - `0 auto` is
         * split into top: 0, left: auto, bottom: 0, right: auto.
         *
         * @param string $value a CSS property value with 1, 2, 3 or 4 sizes
         *
         * @return array<string, string>
         *         an array of values for top, right, bottom and left (using these as associative array keys)
         */
        private function parseCssShorthandValue(string $value): array
        {
        }
    }
    /**
     * This class can evaluate CSS custom properties that are defined and used in inline style attributes.
     */
    final class CssVariableEvaluator extends \Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor\AbstractHtmlProcessor
    {
        /**
         * temporary collection used by {@see replaceVariablesInDeclarations} and callee methods
         *
         * @var array<non-empty-string, string>
         */
        private $currentVariableDefinitions = [];
        /**
         * Replaces all CSS custom property references in inline style attributes with their corresponding values where
         * defined in inline style attributes (either from the element itself or the nearest ancestor).
         *
         * @return $this
         *
         * @throws \UnexpectedValueException
         */
        public function evaluateVariables(): self
        {
        }
        /**
         * @param array<non-empty-string, string> $declarations
         *
         * @return array<non-empty-string, string>
         */
        private function getVariableDefinitionsFromDeclarations(array $declarations): array
        {
        }
        /**
         * Callback function for {@see replaceVariablesInPropertyValue} performing regular expression replacement.
         *
         * @param array<int, string> $matches
         */
        private function getPropertyValueReplacement(array $matches): string
        {
        }
        /**
         * Regular expression based on {@see https://stackoverflow.com/a/54143883/2511031 a StackOverflow answer}.
         */
        private function replaceVariablesInPropertyValue(string $propertyValue): string
        {
        }
        /**
         * @param array<non-empty-string, string> $declarations
         *
         * @return ?array<non-empty-string, string> `null` is returned if no substitutions were made.
         */
        private function replaceVariablesInDeclarations(array $declarations): ?array
        {
        }
        /**
         * @param array<non-empty-string, string> $declarations
         */
        private function getDeclarationsAsString(array $declarations): string
        {
        }
        /**
         * @param array<non-empty-string, string> $ancestorVariableDefinitions
         *
         * @return $this
         */
        private function evaluateVariablesInElementAndDescendants(\DOMElement $element, array $ancestorVariableDefinitions): self
        {
        }
    }
    /**
     * Normalizes HTML:
     * - add a document type (HTML5) if missing
     * - disentangle incorrectly nested tags
     * - add HEAD and BODY elements (if they are missing)
     * - reformat the HTML
     */
    final class HtmlNormalizer extends \Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor\AbstractHtmlProcessor
    {
    }
    /**
     * This class can remove things from HTML.
     */
    final class HtmlPruner extends \Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\HtmlProcessor\AbstractHtmlProcessor
    {
        /**
         * We need to look for display:none, but we need to do a case-insensitive search. Since DOMDocument only
         * supports XPath 1.0, lower-case() isn't available to us. We've thus far only set attributes to lowercase,
         * not attribute values. Consequently, we need to translate() the letters that would be in 'NONE' ("NOE")
         * to lowercase.
         *
         * @var string
         */
        private const DISPLAY_NONE_MATCHER = '//*[@style and contains(translate(translate(@style," ",""),"NOE","noe"),"display:none")' . ' and not(@class and contains(concat(" ", normalize-space(@class), " "), " -emogrifier-keep "))]';
        /**
         * Removes elements that have a "display: none;" style.
         *
         * @return $this
         */
        public function removeElementsWithDisplayNone(): self
        {
        }
        /**
         * Removes classes that are no longer required (e.g. because there are no longer any CSS rules that reference them)
         * from `class` attributes.
         *
         * Note that this does not inspect the CSS, but expects to be provided with a list of classes that are still in use.
         *
         * This method also has the (presumably beneficial) side-effect of minifying (removing superfluous whitespace from)
         * `class` attributes.
         *
         * @param array<array-key, string> $classesToKeep names of classes that should not be removed
         *
         * @return $this
         */
        public function removeRedundantClasses(array $classesToKeep = []): self
        {
        }
        /**
         * Removes classes from the `class` attribute of each element in `$elements`, except any in `$classesToKeep`,
         * removing the `class` attribute itself if the resultant list is empty.
         *
         * @param \DOMNodeList $elements
         * @param array<array-key, string> $classesToKeep
         */
        private function removeClassesFromElements(\DOMNodeList $elements, array $classesToKeep): void
        {
        }
        /**
         * Removes the `class` attribute from each element in `$elements`.
         *
         * @param \DOMNodeList $elements
         */
        private function removeClassAttributeFromElements(\DOMNodeList $elements): void
        {
        }
        /**
         * After CSS has been inlined, there will likely be some classes in `class` attributes that are no longer referenced
         * by any remaining (uninlinable) CSS.  This method removes such classes.
         *
         * Note that it does not inspect the remaining CSS, but uses information readily available from the `CssInliner`
         * instance about the CSS rules that could not be inlined.
         *
         * @param CssInliner $cssInliner object instance that performed the CSS inlining
         *
         * @return $this
         *
         * @throws \BadMethodCallException if `inlineCss` has not first been called on `$cssInliner`
         */
        public function removeRedundantClassesAfterCssInlined(\Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\CssInliner $cssInliner): self
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Pelago\Emogrifier\Utilities {
    /**
     * When computing many array intersections using the same array, it is more efficient to use `array_flip()` first and
     * then `array_intersect_key()`, than `array_intersect()`.  See the discussion at
     * {@link https://stackoverflow.com/questions/6329211/php-array-intersect-efficiency Stack Overflow} for more
     * information.
     *
     * Of course, this is only possible if the arrays contain integer or string values, and either don't contain duplicates,
     * or that fact that duplicates will be removed does not matter.
     *
     * This class takes care of the detail.
     *
     * @internal
     */
    final class ArrayIntersector
    {
        /**
         * the array with which the object was constructed, with all its keys exchanged with their associated values
         *
         * @var array<array-key, array-key>
         */
        private $invertedArray;
        /**
         * Constructs the object with the array that will be reused for many intersection computations.
         *
         * @param array<array-key, array-key> $array
         */
        public function __construct(array $array)
        {
        }
        /**
         * Computes the intersection of `$array` and the array with which this object was constructed.
         *
         * @param array<array-key, array-key> $array
         *
         * @return array<array-key, array-key>
         *         Returns an array containing all of the values in `$array` whose values exist in the array
         *         with which this object was constructed.  Note that keys are preserved, order is maintained, but
         *         duplicates are removed.
         */
        public function intersectWith(array $array): array
        {
        }
    }
    /**
     * Facilitates building a CSS string by appending rule blocks one at a time, checking whether the media query,
     * selectors, or declarations block are the same as those from the preceding block and combining blocks in such cases.
     *
     * Example:
     *  $concatenator = new CssConcatenator();
     *  $concatenator->append(['body'], 'color: blue;');
     *  $concatenator->append(['body'], 'font-size: 16px;');
     *  $concatenator->append(['p'], 'margin: 1em 0;');
     *  $concatenator->append(['ul', 'ol'], 'margin: 1em 0;');
     *  $concatenator->append(['body'], 'font-size: 14px;', '@media screen and (max-width: 400px)');
     *  $concatenator->append(['ul', 'ol'], 'margin: 0.75em 0;', '@media screen and (max-width: 400px)');
     *  $css = $concatenator->getCss();
     *
     * `$css` (if unminified) would contain the following CSS:
     * ` body {
     * `   color: blue;
     * `   font-size: 16px;
     * ` }
     * ` p, ul, ol {
     * `   margin: 1em 0;
     * ` }
     * ` @media screen and (max-width: 400px) {
     * `   body {
     * `     font-size: 14px;
     * `   }
     * `   ul, ol {
     * `     margin: 0.75em 0;
     * `   }
     * ` }
     *
     * @internal
     */
    final class CssConcatenator
    {
        /**
         * Array of media rules in order.  Each element is an object with the following properties:
         * - string `media` - The media query string, e.g. "@media screen and (max-width:639px)", or an empty string for
         *   rules not within a media query block;
         * - object[] `ruleBlocks` - Array of rule blocks in order, where each element is an object with the following
         *   properties:
         *   - mixed[] `selectorsAsKeys` - Array whose keys are selectors for the rule block (values are of no
         *     significance);
         *   - string `declarationsBlock` - The property declarations, e.g. "margin-top: 0.5em; padding: 0".
         *
         * @var array<int, object{
         *   media: string,
         *   ruleBlocks: array<int, object{
         *     selectorsAsKeys: array<string, array-key>,
         *     declarationsBlock: string
         *   }>
         * }>
         */
        private $mediaRules = [];
        /**
         * Appends a declaration block to the CSS.
         *
         * @param array<array-key, string> $selectors
         *        array of selectors for the rule, e.g. ["ul", "ol", "p:first-child"]
         * @param string $declarationsBlock
         *        the property declarations, e.g. "margin-top: 0.5em; padding: 0"
         * @param string $media
         *        the media query for the rule, e.g. "@media screen and (max-width:639px)", or an empty string if none
         */
        public function append(array $selectors, string $declarationsBlock, string $media = ''): void
        {
        }
        /**
         * @return string
         */
        public function getCss(): string
        {
        }
        /**
         * @param string $media The media query for rules to be appended, e.g. "@media screen and (max-width:639px)",
         *        or an empty string if none.
         *
         * @return object{
         *           media: string,
         *           ruleBlocks: array<int, object{
         *             selectorsAsKeys: array<string, array-key>,
         *             declarationsBlock: string
         *           }>
         *         }
         */
        private function getOrCreateMediaRuleToAppendTo(string $media): object
        {
        }
        /**
         * Tests if two sets of selectors are equivalent (i.e. the same selectors, possibly in a different order).
         *
         * @param array<string, array-key> $selectorsAsKeys1
         *        array in which the selectors are the keys, and the values are of no significance
         * @param array<string, array-key> $selectorsAsKeys2 another such array
         *
         * @return bool
         */
        private static function hasEquivalentSelectors(array $selectorsAsKeys1, array $selectorsAsKeys2): bool
        {
        }
        /**
         * @param object{
         *          media: string,
         *          ruleBlocks: array<int, object{
         *            selectorsAsKeys: array<string, array-key>,
         *            declarationsBlock: string
         *          }>
         *        } $mediaRule
         *
         * @return string CSS for the media rule.
         */
        private static function getMediaRuleCss(object $mediaRule): string
        {
        }
        /**
         * @param object{selectorsAsKeys: array<string, array-key>, declarationsBlock: string} $ruleBlock
         *
         * @return string CSS for the rule block.
         */
        private static function getRuleBlockCss(object $ruleBlock): string
        {
        }
    }
    /**
     * Provides a common method for parsing CSS declaration blocks.
     * These might be from actual CSS, or from the `style` attribute of an HTML DOM element.
     *
     * Caches results globally.
     *
     * @internal
     */
    final class DeclarationBlockParser
    {
        /**
         * @var array<string, array<non-empty-string, string>>
         */
        private static $cache = [];
        /**
         * Clears the static declaration block cache.
         *
         * This should be called between processing separate HTML documents to prevent
         * unbounded memory growth in long-running processes.
         */
        public static function clearCache(): void
        {
        }
        /**
         * CSS custom properties (variables) have case-sensitive names, so their case must be preserved.
         * Standard CSS properties have case-insensitive names, which are converted to lowercase.
         *
         * @param non-empty-string $name
         *
         * @return non-empty-string
         */
        public function normalizePropertyName(string $name): string
        {
        }
        /**
         * Parses a CSS declaration block into property name/value pairs.
         *
         * Example:
         *
         * The declaration block
         *
         *   "color: #000; font-weight: bold;"
         *
         * will be parsed into the following array:
         *
         *   "color" => "#000"
         *   "font-weight" => "bold"
         *
         * @param string $declarationBlock the CSS declarations block without the curly braces, may be empty
         *
         * @return array<non-empty-string, string>
         *         the CSS declarations with the property names as array keys and the property values as array values
         *
         * @throws \UnexpectedValueException if an empty property name is encountered (which cannot happen)
         */
        public function parse(string $declarationBlock): array
        {
        }
    }
    /**
     * PHP's `preg_*` functions can return `false` on failure.
     * Failure is rare but may occur with a complex pattern applied to a long subject.
     * Catastrophic backtracking may occur ({@see https://www.regular-expressions.info/catastrophic.html}).
     * Failure may also occur due to programmer error, if an invalid pattern is provided.
     *
     * Catering for failure in each case clutters up the code with error handling.
     * This class provides wrappers for some `preg_*` functions, with errors handled either
     * - by throwing an exception, or
     * - by triggering a user error and providing fallback logic (e.g. returning the subject string unmodified).
     *
     * @internal
     */
    final class Preg
    {
        /**
         * whether to throw exceptions on errors (or call `trigger_error` and implement fallback)
         *
         * @var bool
         */
        private $throwExceptions = false;
        /**
         * Sets whether exceptions should be thrown if an error occurs.
         */
        public function throwExceptions(bool $throw): self
        {
        }
        /**
         * Wraps `preg_replace`, though does not support `$subject` being an array.
         * If an error occurs, and exceptions are not being thrown, the original `$subject` is returned.
         *
         * @param non-empty-string|non-empty-array<non-empty-string> $pattern
         * @param string|non-empty-array<string> $replacement
         *
         * @throws \RuntimeException
         */
        public function replace($pattern, $replacement, string $subject, int $limit = -1, ?int &$count = null): string
        {
        }
        /**
         * Wraps `preg_replace_callback`, though does not support `$subject` being an array.
         * If an error occurs, and exceptions are not being thrown, the original `$subject` is returned.
         *
         * Note that (unlike when calling `preg_replace_callback`), `$callback` cannot be a non-public method
         * represented by an array comprising an object or class name and the method name.
         * To circumvent that, use `\Closure::fromCallable([$objectOrClassName, 'method'])`.
         *
         * @param non-empty-string|non-empty-array<non-empty-string> $pattern
         *
         * @throws \RuntimeException
         */
        public function replaceCallback($pattern, callable $callback, string $subject, int $limit = -1, ?int &$count = null): string
        {
        }
        /**
         * Wraps `preg_split`.
         * If an error occurs, and exceptions are not being thrown,
         * a single-element array containing the original `$subject` is returned.
         * This method does not support the `PREG_SPLIT_OFFSET_CAPTURE` flag and will throw an exception if it is specified.
         *
         * @param non-empty-string $pattern
         *
         * @return array<int, string>
         *
         * @throws \RuntimeException
         */
        public function split(string $pattern, string $subject, int $limit = -1, int $flags = 0): array
        {
        }
        /**
         * Wraps `preg_match`.
         * If an error occurs, and exceptions are not being thrown,
         * zero (`0`) is returned, and if the `$matches` parameter is provided, it is set to an empty array.
         * This method does not currently support the `$flags` or `$offset` parameters.
         *
         * @param non-empty-string $pattern
         * @param array<int, string> $matches
         *
         * @return 0|1
         *
         * @throws \RuntimeException
         */
        public function match(string $pattern, string $subject, ?array &$matches = null): int
        {
        }
        /**
         * Wraps `preg_match_all`.
         *
         * If an error occurs, and exceptions are not being thrown, zero (`0`) is returned.
         *
         * In the error case, if the `$matches` parameter is provided, it is set to an array containing empty arrays for the
         * full pattern match and any possible subpattern match that might be expected.
         * The algorithm to determine the length of this array simply counts the number of opening parentheses in the
         * `$pattern`, which may result in a longer array than expected, but guarantees that it is at least as long as
         * expected.
         *
         * This method does not currently support the `$flags` or `$offset` parameters.
         *
         * @param non-empty-string $pattern
         * @param array<int, array<int, string>> $matches
         *
         * @throws \RuntimeException
         */
        public function matchAll(string $pattern, string $subject, ?array &$matches = null): int
        {
        }
        /**
         * Obtains the name of the error constant for `preg_last_error`
         * (based on code posted at {@see https://www.php.net/manual/en/function.preg-last-error.php#124124})
         * and puts it into an error message which is either passed to `trigger_error`
         * or used in the exception which is thrown (depending on the `$throwExceptions` property).
         *
         * @throws \RuntimeException
         */
        private function logOrThrowPregLastError(): void
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS {
    interface Renderable
    {
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString();
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat);
        /**
         * @return int
         */
        public function getLineNo();
    }
    /**
     * Represents any entity in the CSS that is encapsulated by a class.
     *
     * Its primary purpose is to provide a type for use with `Document::getAllValues()`
     * when a subset of values from a particular part of the document is required.
     *
     * Thus, elements which don't contain `Value`s (such as statement at-rules) don't need to implement this.
     *
     * It extends `Renderable` because every element is renderable.
     */
    interface CSSElement extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Renderable
    {
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment {
    interface Commentable
    {
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments);
        /**
         * @return array<array-key, Comment>
         */
        public function getComments();
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments);
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property {
    interface AtRule extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Renderable, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment\Commentable
    {
        /**
         * Since there are more set rules than block rules,
         * we’re whitelisting the block rules and have anything else be treated as a set rule.
         *
         * @var string
         *
         * @internal since 8.5.2
         */
        const BLOCK_RULES = 'media/document/supports/region-style/font-feature-values';
        /**
         * … and more font-specific ones (to be used inside font-feature-values)
         *
         * @var string
         *
         * @internal since 8.5.2
         */
        const SET_RULES = 'font-face/counter-style/page/swash/styleset/annotation';
        /**
         * @return string|null
         */
        public function atRuleName();
        /**
         * @return string|null
         */
        public function atRuleArgs();
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position {
    /**
     * Represents a CSS item that may have a position in the source CSS document (line number and possibly column number).
     *
     * A standard implementation of this interface is available in the `Position` trait.
     */
    interface Positionable
    {
        /**
         * @return int<1, max>|null
         */
        public function getLineNumber();
        /**
         * @return int<0, max>
         *
         * @deprecated in version 8.9.0, will be removed in v9.0. Use `getLineNumber()` instead.
         */
        public function getLineNo();
        /**
         * @return int<0, max>|null
         */
        public function getColumnNumber();
        /**
         * @return int<0, max>
         *
         * @deprecated in version 8.9.0, will be removed in v9.0. Use `getColumnNumber()` instead.
         */
        public function getColNo();
        /**
         * @param int<0, max>|null $lineNumber
         *        Providing zero for this parameter is deprecated in version 8.9.0, and will not be supported from v9.0.
         *        Use `null` instead when no line number is available.
         * @param int<0, max>|null $columnNumber
         */
        public function setPosition($lineNumber, $columnNumber = null);
    }
    /**
     * Provides a standard reusable implementation of `Positionable`.
     *
     * @internal
     *
     * @phpstan-require-implements Positionable
     */
    trait Position
    {
        /**
         * @var int<1, max>|null
         */
        protected $lineNumber;
        /**
         * @var int<0, max>|null
         */
        protected $columnNumber;
        /**
         * @return int<1, max>|null
         */
        public function getLineNumber()
        {
        }
        /**
         * @return int<0, max>
         */
        public function getLineNo()
        {
        }
        /**
         * @return int<0, max>|null
         */
        public function getColumnNumber()
        {
        }
        /**
         * @return int<0, max>
         */
        public function getColNo()
        {
        }
        /**
         * @param int<0, max>|null $lineNumber
         * @param int<0, max>|null $columnNumber
         */
        public function setPosition($lineNumber, $columnNumber = null)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList {
    /**
     * This is the most generic container available. It can contain `DeclarationBlock`s (rule sets with a selector),
     * `RuleSet`s as well as other `CSSList` objects.
     *
     * It can also contain `Import` and `Charset` objects stemming from at-rules.
     */
    abstract class CSSList implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment\Commentable, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSElement, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @var array<int, RuleSet|CSSList|Import|Charset>
         *
         * @internal since 8.8.0
         */
        protected $aContents;
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @return void
         *
         * @throws UnexpectedTokenException
         * @throws SourceException
         *
         * @internal since V8.8.0
         */
        public static function parseList(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSList $oList)
        {
        }
        /**
         * @return AtRuleBlockList|KeyFrame|Charset|CSSNamespace|Import|AtRuleSet|DeclarationBlock|null|false
         *
         * @throws SourceException
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        private static function parseListItem(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSList $oList)
        {
        }
        /**
         * @param ParserState $oParserState
         *
         * @return AtRuleBlockList|KeyFrame|Charset|CSSNamespace|Import|AtRuleSet|null
         *
         * @throws SourceException
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         */
        private static function parseAtRule(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * Tests an identifier for a given value. Since identifiers are all keywords, they can be vendor-prefixed.
         * We need to check for these versions too.
         *
         * @param string $sIdentifier
         * @param string $sMatch
         *
         * @return bool
         */
        private static function identifierIs($sIdentifier, $sMatch)
        {
        }
        /**
         * Prepends an item to the list of contents.
         *
         * @param RuleSet|CSSList|Import|Charset $oItem
         *
         * @return void
         */
        public function prepend($oItem)
        {
        }
        /**
         * Appends an item to the list of contents.
         *
         * @param RuleSet|CSSList|Import|Charset $oItem
         *
         * @return void
         */
        public function append($oItem)
        {
        }
        /**
         * Splices the list of contents.
         *
         * @param int $iOffset
         * @param int $iLength
         * @param array<int, RuleSet|CSSList|Import|Charset> $mReplacement
         *
         * @return void
         */
        public function splice($iOffset, $iLength = null, $mReplacement = null)
        {
        }
        /**
         * Inserts an item in the CSS list before its sibling. If the desired sibling cannot be found,
         * the item is appended at the end.
         *
         * @param RuleSet|CSSList|Import|Charset $item
         * @param RuleSet|CSSList|Import|Charset $sibling
         */
        public function insertBefore($item, $sibling)
        {
        }
        /**
         * Removes an item from the CSS list.
         *
         * @param RuleSet|Import|Charset|CSSList $oItemToRemove
         *        May be a RuleSet (most likely a DeclarationBlock), a Import,
         *        a Charset or another CSSList (most likely a MediaQuery)
         *
         * @return bool whether the item was removed
         */
        public function remove($oItemToRemove)
        {
        }
        /**
         * Replaces an item from the CSS list.
         *
         * @param RuleSet|Import|Charset|CSSList $oOldItem
         *        May be a `RuleSet` (most likely a `DeclarationBlock`), an `Import`, a `Charset`
         *        or another `CSSList` (most likely a `MediaQuery`)
         *
         * @return bool
         */
        public function replace($oOldItem, $mNewItem)
        {
        }
        /**
         * @param array<int, RuleSet|Import|Charset|CSSList> $aContents
         */
        public function setContents(array $aContents)
        {
        }
        /**
         * Removes a declaration block from the CSS list if it matches all given selectors.
         *
         * @param DeclarationBlock|array<array-key, Selector>|string $mSelector the selectors to match
         * @param bool $bRemoveAll whether to stop at the first declaration block found or remove all blocks
         *
         * @return void
         */
        public function removeDeclarationBlockBySelector($mSelector, $bRemoveAll = false)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @return string
         */
        protected function renderListContents(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\OutputFormat $oOutputFormat)
        {
        }
        /**
         * Return true if the list can not be further outdented. Only important when rendering.
         *
         * @return bool
         */
        abstract public function isRootList();
        /**
         * Returns the stored items.
         *
         * @return array<int, RuleSet|Import|Charset|CSSList>
         */
        public function getContents()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<array-key, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
    }
    /**
     * A `CSSBlockList` is a `CSSList` whose `DeclarationBlock`s are guaranteed to contain valid declaration blocks or
     * at-rules.
     *
     * Most `CSSList`s conform to this category but some at-rules (such as `@keyframes`) do not.
     */
    abstract class CSSBlockList extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSList
    {
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @param array<int, DeclarationBlock> $aResult
         *
         * @return void
         */
        protected function allDeclarationBlocks(array &$aResult)
        {
        }
        /**
         * @param array<int, RuleSet> $aResult
         *
         * @return void
         */
        protected function allRuleSets(array &$aResult)
        {
        }
        /**
         * Returns all `Value` objects found recursively in `Rule`s in the tree.
         *
         * @param CSSElement|string|null $element
         *        This is the `CSSList` or `RuleSet` to start the search from (defaults to the whole document).
         *        If a string is given, it is used as a rule name filter.
         *        Passing a string for this parameter is deprecated in version 8.9.0, and will not work from v9.0;
         *        use the following parameter to pass a rule name filter instead.
         * @param string|bool|null $ruleSearchPatternOrSearchInFunctionArguments
         *        This allows filtering rules by property name
         *        (e.g. if "color" is passed, only `Value`s from `color` properties will be returned,
         *        or if "font-" is provided, `Value`s from all font rules, like `font-size`, and including `font` itself,
         *        will be returned).
         *        If a Boolean is provided, it is treated as the `$searchInFunctionArguments` argument.
         *        Passing a Boolean for this parameter is deprecated in version 8.9.0, and will not work from v9.0;
         *        use the `$searchInFunctionArguments` parameter instead.
         * @param bool $searchInFunctionArguments whether to also return Value objects used as Function arguments.
         *
         * @return array<int, Value>
         *
         * @see RuleSet->getRules()
         */
        public function getAllValues($element = null, $ruleSearchPatternOrSearchInFunctionArguments = null, $searchInFunctionArguments = false)
        {
        }
        /**
         * @param CSSElement|string $oElement
         * @param array<int, Value> $aResult
         * @param string|null $sSearchString
         * @param bool $bSearchInFunctionArguments
         *
         * @return void
         */
        protected function allValues($oElement, array &$aResult, $sSearchString = null, $bSearchInFunctionArguments = false)
        {
        }
        /**
         * @param array<int, Selector> $aResult
         * @param string|null $sSpecificitySearch
         *
         * @return void
         */
        protected function allSelectors(array &$aResult, $sSpecificitySearch = null)
        {
        }
    }
    /**
     * A `BlockList` constructed by an unknown at-rule. `@media` rules are rendered into `AtRuleBlockList` objects.
     */
    class AtRuleBlockList extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSBlockList implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule
    {
        /**
         * @var string
         */
        private $sType;
        /**
         * @var string
         */
        private $sArgs;
        /**
         * @param string $sType
         * @param string $sArgs
         * @param int $iLineNo
         */
        public function __construct($sType, $sArgs = '', $iLineNo = 0)
        {
        }
        /**
         * @return string
         */
        public function atRuleName()
        {
        }
        /**
         * @return string
         */
        public function atRuleArgs()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @return bool
         */
        public function isRootList()
        {
        }
    }
    /**
     * This class represents the root of a parsed CSS file. It contains all top-level CSS contents: mostly declaration
     * blocks, but also any at-rules encountered (`Import` and `Charset`).
     */
    class Document extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSBlockList
    {
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @return Document
         *
         * @throws SourceException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * Gets all `DeclarationBlock` objects recursively, no matter how deeply nested the selectors are.
         * Aliased as `getAllSelectors()`.
         *
         * @return array<int, DeclarationBlock>
         */
        public function getAllDeclarationBlocks()
        {
        }
        /**
         * Gets all `DeclarationBlock` objects recursively.
         *
         * @return array<int, DeclarationBlock>
         *
         * @deprecated will be removed in version 9.0; use `getAllDeclarationBlocks()` instead
         */
        public function getAllSelectors()
        {
        }
        /**
         * Returns all `RuleSet` objects recursively found in the tree, no matter how deeply nested the rule sets are.
         *
         * @return array<int, RuleSet>
         */
        public function getAllRuleSets()
        {
        }
        /**
         * Returns all `Selector` objects with the requested specificity found recursively in the tree.
         *
         * Note that this does not yield the full `DeclarationBlock` that the selector belongs to
         * (and, currently, there is no way to get to that).
         *
         * @param string|null $sSpecificitySearch
         *        An optional filter by specificity.
         *        May contain a comparison operator and a number or just a number (defaults to "==").
         *
         * @return array<int, Selector>
         * @example `getSelectorsBySpecificity('>= 100')`
         *
         */
        public function getSelectorsBySpecificity($sSpecificitySearch = null)
        {
        }
        /**
         * Expands all shorthand properties to their long value.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandShorthands()
        {
        }
        /**
         * Create shorthands properties whenever possible.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createShorthands()
        {
        }
        /**
         * Overrides `render()` to make format argument optional.
         *
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat = null)
        {
        }
        /**
         * @return bool
         */
        public function isRootList()
        {
        }
    }
    class KeyFrame extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSList\CSSList implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule
    {
        /**
         * @var string|null
         */
        private $vendorKeyFrame;
        /**
         * @var string|null
         */
        private $animationName;
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @param string $vendorKeyFrame
         */
        public function setVendorKeyFrame($vendorKeyFrame)
        {
        }
        /**
         * @return string|null
         */
        public function getVendorKeyFrame()
        {
        }
        /**
         * @param string $animationName
         */
        public function setAnimationName($animationName)
        {
        }
        /**
         * @return string|null
         */
        public function getAnimationName()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @return bool
         */
        public function isRootList()
        {
        }
        /**
         * @return string|null
         */
        public function atRuleName()
        {
        }
        /**
         * @return string|null
         */
        public function atRuleArgs()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment {
    class Comment implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Renderable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var string
         *
         * @internal since 8.8.0
         */
        protected $sComment;
        /**
         * @param string $sComment
         * @param int $iLineNo
         */
        public function __construct($sComment = '', $iLineNo = 0)
        {
        }
        /**
         * @return string
         */
        public function getComment()
        {
        }
        /**
         * @param string $sComment
         *
         * @return void
         */
        public function setComment($sComment)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS {
    /**
     * Extending this class is deprecated in version 8.8.0; it will be made `final` in version 9.0.0.
     *
     * @method OutputFormat setSemicolonAfterLastRule(bool $bSemicolonAfterLastRule) Set whether semicolons are added after
     *     last rule.
     */
    class OutputFormat
    {
        /**
         * Value format: `"` means double-quote, `'` means single-quote
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sStringQuotingType = '"';
        /**
         * Output RGB colors in hash notation if possible
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bRGBHashNotation = true;
        /**
         * Declaration format
         *
         * Semicolon after the last rule of a declaration block can be omitted. To do that, set this false.
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bSemicolonAfterLastRule = true;
        /**
         * Spacing
         * Note that these strings are not sanity-checked: the value should only consist of whitespace
         * Any newline character will be indented according to the current level.
         * The triples (After, Before, Between) can be set using a wildcard (e.g. `$oFormat->set('Space*Rules', "\n");`)
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceAfterRuleName = ' ';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBeforeRules = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceAfterRules = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBetweenRules = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBeforeBlocks = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceAfterBlocks = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBetweenBlocks = "\n";
        /**
         * Content injected in and around at-rule blocks.
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sBeforeAtRuleBlock = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sAfterAtRuleBlock = '';
        /**
         * This is what’s printed before and after the comma if a declaration block contains multiple selectors.
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBeforeSelectorSeparator = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceAfterSelectorSeparator = ' ';
        /**
         * This is what’s inserted before the separator in value lists, by default.
         *
         * `array` is deprecated in version 8.8.0, and will be removed in version 9.0.0.
         * To set the spacing for specific separators, use {@see $aSpaceBeforeListArgumentSeparators} instead.
         *
         * @var string|array<non-empty-string, string>
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBeforeListArgumentSeparator = '';
        /**
         * Keys are separators (e.g. `,`).  Values are the space sequence to insert, or an empty string.
         *
         * @var array<non-empty-string, string>
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $aSpaceBeforeListArgumentSeparators = [];
        /**
         * This is what’s inserted after the separator in value lists, by default.
         *
         * `array` is deprecated in version 8.8.0, and will be removed in version 9.0.0.
         * To set the spacing for specific separators, use {@see $aSpaceAfterListArgumentSeparators} instead.
         *
         * @var string|array<non-empty-string, string>
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceAfterListArgumentSeparator = '';
        /**
         * Keys are separators (e.g. `,`).  Values are the space sequence to insert, or an empty string.
         *
         * @var array<non-empty-string, string>
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $aSpaceAfterListArgumentSeparators = [];
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sSpaceBeforeOpeningBrace = ' ';
        /**
         * Content injected in and around declaration blocks.
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sBeforeDeclarationBlock = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sAfterDeclarationBlockSelectors = '';
        /**
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sAfterDeclarationBlock = '';
        /**
         * Indentation character(s) per level. Only applicable if newlines are used in any of the spacing settings.
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sIndentation = "\t";
        /**
         * Output exceptions.
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bIgnoreExceptions = false;
        /**
         * Render comments for lists and RuleSets
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bRenderComments = false;
        /**
         * @var OutputFormatter|null
         */
        private $oFormatter = null;
        /**
         * @var OutputFormat|null
         */
        private $oNextLevelFormat = null;
        /**
         * @var int
         */
        private $iIndentationLevel = 0;
        /**
         * @internal since V8.8.0. Use the factory methods `create()`, `createCompact()`, or `createPretty()` instead.
         */
        public function __construct()
        {
        }
        /**
         * @param string $sName
         *
         * @return string|null
         *
         * @deprecated since 8.8.0, will be removed in 9.0.0. Use specific getters instead.
         */
        public function get($sName)
        {
        }
        /**
         * @param array<array-key, string>|string $aNames
         * @param mixed $mValue
         *
         * @return self|false
         *
         * @deprecated since 8.8.0, will be removed in 9.0.0. Use specific setters instead.
         */
        public function set($aNames, $mValue)
        {
        }
        /**
         * @param string $sMethodName
         * @param array<array-key, mixed> $aArguments
         *
         * @return mixed
         *
         * @throws \Exception
         */
        public function __call($sMethodName, array $aArguments)
        {
        }
        /**
         * @param int $iNumber
         *
         * @return self
         */
        public function indentWithTabs($iNumber = 1)
        {
        }
        /**
         * @param int $iNumber
         *
         * @return self
         */
        public function indentWithSpaces($iNumber = 2)
        {
        }
        /**
         * @return OutputFormat
         *
         * @internal since V8.8.0
         */
        public function nextLevel()
        {
        }
        /**
         * @return void
         */
        public function beLenient()
        {
        }
        /**
         * @return OutputFormatter
         *
         * @internal since 8.8.0
         */
        public function getFormatter()
        {
        }
        /**
         * @return int
         *
         * @deprecated #869 since version V8.8.0, will be removed in V9.0.0. Use `getIndentationLevel()` instead.
         */
        public function level()
        {
        }
        /**
         * Creates an instance of this class without any particular formatting settings.
         *
         * @return self
         */
        public static function create()
        {
        }
        /**
         * Creates an instance of this class with a preset for compact formatting.
         *
         * @return self
         */
        public static function createCompact()
        {
        }
        /**
         * Creates an instance of this class with a preset for pretty formatting.
         *
         * @return self
         */
        public static function createPretty()
        {
        }
    }
    /**
     * @internal since 8.8.0
     */
    class OutputFormatter
    {
        /**
         * @var OutputFormat
         */
        private $oFormat;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\OutputFormat $oFormat)
        {
        }
        /**
         * @param string $sName
         * @param string|null $sType
         *
         * @return string
         */
        public function space($sName, $sType = null)
        {
        }
        /**
         * @return string
         */
        public function spaceAfterRuleName()
        {
        }
        /**
         * @return string
         */
        public function spaceBeforeRules()
        {
        }
        /**
         * @return string
         */
        public function spaceAfterRules()
        {
        }
        /**
         * @return string
         */
        public function spaceBetweenRules()
        {
        }
        /**
         * @return string
         */
        public function spaceBeforeBlocks()
        {
        }
        /**
         * @return string
         */
        public function spaceAfterBlocks()
        {
        }
        /**
         * @return string
         */
        public function spaceBetweenBlocks()
        {
        }
        /**
         * @return string
         */
        public function spaceBeforeSelectorSeparator()
        {
        }
        /**
         * @return string
         */
        public function spaceAfterSelectorSeparator()
        {
        }
        /**
         * @param string $sSeparator
         *
         * @return string
         */
        public function spaceBeforeListArgumentSeparator($sSeparator)
        {
        }
        /**
         * @param string $sSeparator
         *
         * @return string
         */
        public function spaceAfterListArgumentSeparator($sSeparator)
        {
        }
        /**
         * @return string
         */
        public function spaceBeforeOpeningBrace()
        {
        }
        /**
         * Runs the given code, either swallowing or passing exceptions, depending on the `bIgnoreExceptions` setting.
         *
         * @param string $cCode the name of the function to call
         *
         * @return string|null
         */
        public function safely($cCode)
        {
        }
        /**
         * Clone of the `implode` function, but calls `render` with the current output format instead of `__toString()`.
         *
         * @param string $sSeparator
         * @param array<array-key, Renderable|string> $aValues
         * @param bool $bIncreaseLevel
         *
         * @return string
         */
        public function implode($sSeparator, array $aValues, $bIncreaseLevel = false)
        {
        }
        /**
         * @param string $sString
         *
         * @return string
         */
        public function removeLastSemicolon($sString)
        {
        }
        /**
         *
         * @param array<Commentable> $aComments
         *
         * @return string
         */
        public function comments(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment\Commentable $oCommentable)
        {
        }
        /**
         * @param string $sSpaceString
         *
         * @return string
         */
        private function prepareSpace($sSpaceString)
        {
        }
        /**
         * @return string
         */
        private function indent()
        {
        }
    }
    /**
     * This class parses CSS from text into a data structure.
     */
    class Parser
    {
        /**
         * @var ParserState
         */
        private $oParserState;
        /**
         * @param string $sText the complete CSS as text (i.e., usually the contents of a CSS file)
         * @param Settings|null $oParserSettings
         * @param int $iLineNo the line number (starting from 1, not from 0)
         */
        public function __construct($sText, $oParserSettings = null, $iLineNo = 1)
        {
        }
        /**
         * Sets the charset to be used if the CSS does not contain an `@charset` declaration.
         *
         * @param string $sCharset
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed in version 9.0.0 with #687
         */
        public function setCharset($sCharset)
        {
        }
        /**
         * Returns the charset that is used if the CSS does not contain an `@charset` declaration.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed in version 9.0.0 with #687
         */
        public function getCharset()
        {
        }
        /**
         * Parses the CSS provided to the constructor and creates a `Document` from it.
         *
         * @return Document
         *
         * @throws SourceException
         */
        public function parse()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing {
    /**
     * @internal since 8.7.0
     */
    class Anchor
    {
        /**
         * @var int
         */
        private $iPosition;
        /**
         * @var \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState
         */
        private $oParserState;
        /**
         * @param int $iPosition
         * @param \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState
         */
        public function __construct($iPosition, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @return void
         */
        public function backtrack()
        {
        }
    }
    class SourceException extends \Exception implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @param string $sMessage
         * @param int $iLineNo
         */
        public function __construct($sMessage, $iLineNo = 0)
        {
        }
    }
    /**
     * Thrown if the CSS parser attempts to print something invalid.
     */
    class OutputException extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\SourceException
    {
        /**
         * @param string $sMessage
         * @param int $iLineNo
         */
        public function __construct($sMessage, $iLineNo = 0)
        {
        }
    }
    /**
     * @internal since 8.7.0
     */
    class ParserState
    {
        /**
         * @var null
         *
         * @internal since 8.5.2
         */
        const EOF = null;
        /**
         * @var Settings
         */
        private $oParserSettings;
        /**
         * @var string
         */
        private $sText;
        /**
         * @var array<int, string>
         */
        private $aText;
        /**
         * @var int
         */
        private $iCurrentPosition;
        /**
         * will only be used if the CSS does not contain an `@charset` declaration
         *
         * @var string
         */
        private $sCharset;
        /**
         * @var int
         */
        private $iLength;
        /**
         * @var int
         */
        private $iLineNo;
        /**
         * @param string $sText the complete CSS as text (i.e., usually the contents of a CSS file)
         * @param int $iLineNo
         */
        public function __construct($sText, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Settings $oParserSettings, $iLineNo = 1)
        {
        }
        /**
         * Sets the charset to be used if the CSS does not contain an `@charset` declaration.
         *
         * @param string $sCharset
         *
         * @return void
         */
        public function setCharset($sCharset)
        {
        }
        /**
         * Returns the charset that is used if the CSS does not contain an `@charset` declaration.
         *
         * @return string
         */
        public function getCharset()
        {
        }
        /**
         * @return int
         */
        public function currentLine()
        {
        }
        /**
         * @return int
         */
        public function currentColumn()
        {
        }
        /**
         * @return Settings
         */
        public function getSettings()
        {
        }
        /**
         * @return \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\Anchor
         */
        public function anchor()
        {
        }
        /**
         * @param int $iPosition
         *
         * @return void
         */
        public function setPosition($iPosition)
        {
        }
        /**
         * @param bool $bIgnoreCase
         *
         * @return string
         *
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public function parseIdentifier($bIgnoreCase = true)
        {
        }
        /**
         * @param bool $bIsForIdentifier
         *
         * @return string|null
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public function parseCharacter($bIsForIdentifier)
        {
        }
        /**
         * @return array<int, Comment>|void
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        public function consumeWhiteSpace()
        {
        }
        /**
         * @param string $sString
         * @param bool $bCaseInsensitive
         *
         * @return bool
         */
        public function comes($sString, $bCaseInsensitive = false)
        {
        }
        /**
         * @param int $iLength
         * @param int $iOffset
         *
         * @return string
         */
        public function peek($iLength = 1, $iOffset = 0)
        {
        }
        /**
         * @param int $mValue
         *
         * @return string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        public function consume($mValue = 1)
        {
        }
        /**
         * @param string $mExpression
         * @param int|null $iMaxLength
         *
         * @return string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        public function consumeExpression($mExpression, $iMaxLength = null)
        {
        }
        /**
         * @return Comment|false
         */
        public function consumeComment()
        {
        }
        /**
         * @return bool
         */
        public function isEnd()
        {
        }
        /**
         * @param array<array-key, string>|string $aEnd
         * @param string $bIncludeEnd
         * @param string $consumeEnd
         * @param array<int, Comment> $comments
         *
         * @return string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        public function consumeUntil($aEnd, $bIncludeEnd = false, $consumeEnd = false, array &$comments = [])
        {
        }
        /**
         * @return string
         */
        private function inputLeft()
        {
        }
        /**
         * @param string $sString1
         * @param string $sString2
         * @param bool $bCaseInsensitive
         *
         * @return bool
         */
        public function streql($sString1, $sString2, $bCaseInsensitive = true)
        {
        }
        /**
         * @param int $iAmount
         *
         * @return void
         */
        public function backtrack($iAmount)
        {
        }
        /**
         * @param string $sString
         *
         * @return int
         */
        public function strlen($sString)
        {
        }
        /**
         * @param int $iStart
         * @param int $iLength
         *
         * @return string
         */
        private function substr($iStart, $iLength)
        {
        }
        /**
         * @param string $sString
         *
         * @return string
         */
        private function strtolower($sString)
        {
        }
        /**
         * @param string $sString
         *
         * @return array<int, string>
         */
        private function strsplit($sString)
        {
        }
        /**
         * @param string $sString
         * @param string $sNeedle
         * @param int $iOffset
         *
         * @return int|false
         */
        private function strpos($sString, $sNeedle, $iOffset)
        {
        }
    }
    /**
     * Thrown if the CSS parser encounters a token it did not expect.
     */
    class UnexpectedTokenException extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\SourceException
    {
        /**
         * @var string
         */
        private $sExpected;
        /**
         * @var string
         */
        private $sFound;
        /**
         * Possible values: literal, identifier, count, expression, search
         *
         * @var string
         */
        private $sMatchType;
        /**
         * @param string $sExpected
         * @param string $sFound
         * @param string $sMatchType
         * @param int $iLineNo
         */
        public function __construct($sExpected, $sFound, $sMatchType = 'literal', $iLineNo = 0)
        {
        }
    }
    /**
     * Thrown if the CSS parser encounters end of file it did not expect.
     *
     * Extends `UnexpectedTokenException` in order to preserve backwards compatibility.
     */
    class UnexpectedEOFException extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\UnexpectedTokenException
    {
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property {
    /**
     * `CSSNamespace` represents an `@namespace` rule.
     */
    class CSSNamespace implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var string
         */
        private $mUrl;
        /**
         * @var string
         */
        private $sPrefix;
        /**
         * @var int
         */
        private $iLineNo;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @param string $mUrl
         * @param string|null $sPrefix
         * @param int $iLineNo
         */
        public function __construct($mUrl, $sPrefix = null, $iLineNo = 0)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @return string
         */
        public function getUrl()
        {
        }
        /**
         * @return string|null
         */
        public function getPrefix()
        {
        }
        /**
         * @param string $mUrl
         *
         * @return void
         */
        public function setUrl($mUrl)
        {
        }
        /**
         * @param string $sPrefix
         *
         * @return void
         */
        public function setPrefix($sPrefix)
        {
        }
        /**
         * @return string
         */
        public function atRuleName()
        {
        }
        /**
         * @return array<int, string>
         */
        public function atRuleArgs()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<array-key, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
    }
    /**
     * Class representing an `@charset` rule.
     *
     * The following restrictions apply:
     * - May not be found in any CSSList other than the Document.
     * - May only appear at the very top of a Document’s contents.
     * - Must not appear more than once.
     */
    class Charset implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var CSSString
         */
        private $oCharset;
        /**
         * @var int
         *
         * @internal since 8.8.0
         */
        protected $iLineNo;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @param CSSString $oCharset
         * @param int $iLineNo
         */
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\CSSString $oCharset, $iLineNo = 0)
        {
        }
        /**
         * @param string|CSSString $oCharset
         *
         * @return void
         */
        public function setCharset($sCharset)
        {
        }
        /**
         * @return string
         */
        public function getCharset()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @return string
         */
        public function atRuleName()
        {
        }
        /**
         * @return string
         */
        public function atRuleArgs()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<array-key, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
    }
    /**
     * Class representing an `@import` rule.
     */
    class Import implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var URL
         */
        private $oLocation;
        /**
         * @var string
         */
        private $sMediaQuery;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @param URL $oLocation
         * @param string $sMediaQuery
         * @param int $iLineNo
         */
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\URL $oLocation, $sMediaQuery, $iLineNo = 0)
        {
        }
        /**
         * @param URL $oLocation
         *
         * @return void
         */
        public function setLocation($oLocation)
        {
        }
        /**
         * @return URL
         */
        public function getLocation()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @return string
         */
        public function atRuleName()
        {
        }
        /**
         * @return array<int, URL|string>
         */
        public function atRuleArgs()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<array-key, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
        /**
         * @return string
         */
        public function getMediaQuery()
        {
        }
    }
    /**
     * Class representing a single CSS selector. Selectors have to be split by the comma prior to being passed into this
     * class.
     */
    class Selector
    {
        /**
         * regexp for specificity calculations
         *
         * @var string
         *
         * @internal
         */
        const NON_ID_ATTRIBUTES_AND_PSEUDO_CLASSES_RX = '/
        (\.[\w]+)                   # classes
        |
        \[(\w+)                     # attributes
        |
        (\:(                        # pseudo classes
            link|visited|active
            |hover|focus
            |lang
            |target
            |enabled|disabled|checked|indeterminate
            |root
            |nth-child|nth-last-child|nth-of-type|nth-last-of-type
            |first-child|last-child|first-of-type|last-of-type
            |only-child|only-of-type
            |empty|contains
        ))
        /ix';
        /**
         * regexp for specificity calculations
         *
         * @var string
         *
         * @internal
         */
        const ELEMENTS_AND_PSEUDO_ELEMENTS_RX = '/
        ((^|[\s\+\>\~]+)[\w]+   # elements
        |
        \:{1,2}(                # pseudo-elements
            after|before|first-letter|first-line|selection
        ))
        /ix';
        /**
         * regexp for specificity calculations
         *
         * @var string
         *
         * @internal since 8.5.2
         */
        const SELECTOR_VALIDATION_RX = '/
        ^(
            (?:
                [a-zA-Z0-9\x{00A0}-\x{FFFF}_^$|*="\'~\[\]()\-\s\.:#+>]* # any sequence of valid unescaped characters
                (?:\\\\.)?                                              # a single escaped character
                (?:([\'"]).*?(?<!\\\\)\2)?                              # a quoted text like [id="example"]
            )*
        )$
        /ux';
        /**
         * @var string
         */
        private $sSelector;
        /**
         * @var int|null
         */
        private $iSpecificity;
        /**
         * @param string $sSelector
         *
         * @return bool
         *
         * @internal since V8.8.0
         */
        public static function isValid($sSelector)
        {
        }
        /**
         * @param string $sSelector
         * @param bool $bCalculateSpecificity @deprecated since V8.8.0, will be removed in V9.0.0
         */
        public function __construct($sSelector, $bCalculateSpecificity = false)
        {
        }
        /**
         * @return string
         */
        public function getSelector()
        {
        }
        /**
         * @param string $sSelector
         *
         * @return void
         */
        public function setSelector($sSelector)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @return int
         */
        public function getSpecificity()
        {
        }
    }
    class KeyframeSelector extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\Selector
    {
        /**
         * regexp for specificity calculations
         *
         * @var string
         *
         * @internal since 8.5.2
         */
        const SELECTOR_VALIDATION_RX = '/
    ^(
        (?:
            [a-zA-Z0-9\x{00A0}-\x{FFFF}_^$|*="\'~\[\]()\-\s\.:#+>]* # any sequence of valid unescaped characters
            (?:\\\\.)?                                              # a single escaped character
            (?:([\'"]).*?(?<!\\\\)\2)?                              # a quoted text like [id="example"]
        )*
    )|
    (\d+%)                                                          # keyframe animation progress percentage (e.g. 50%)
    $
    /ux';
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Rule {
    /**
     * `Rule`s just have a string key (the rule) and a 'Value'.
     *
     * In CSS, `Rule`s are expressed as follows: “key: value[0][0] value[0][1], value[1][0] value[1][1];”
     */
    class Rule implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment\Commentable, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSElement, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @var string
         */
        private $sRule;
        /**
         * @var RuleValueList|string|null
         */
        private $mValue;
        /**
         * @var bool
         */
        private $bIsImportant;
        /**
         * @var array<int, int>
         */
        private $aIeHack;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @param string $sRule
         * @param int $iLineNo
         * @param int $iColNo
         */
        public function __construct($sRule, $iLineNo = 0, $iColNo = 0)
        {
        }
        /**
         * @param array<int, Comment> $commentsBeforeRule
         *
         * @return Rule
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $commentsBeforeRule = [])
        {
        }
        /**
         * Returns a list of delimiters (or separators).
         * The first item is the innermost separator (or, put another way, the highest-precedence operator).
         * The sequence continues to the outermost separator (or lowest-precedence operator).
         *
         * @param string $sRule
         *
         * @return list<non-empty-string>
         */
        private static function listDelimiterForRule($sRule)
        {
        }
        /**
         * @param string $sRule
         *
         * @return void
         */
        public function setRule($sRule)
        {
        }
        /**
         * @return string
         */
        public function getRule()
        {
        }
        /**
         * @return RuleValueList|string|null
         */
        public function getValue()
        {
        }
        /**
         * @param RuleValueList|string|null $mValue
         *
         * @return void
         */
        public function setValue($mValue)
        {
        }
        /**
         * @param array<array-key, array<array-key, RuleValueList>> $aSpaceSeparatedValues
         *
         * @return RuleValueList
         *
         * @deprecated will be removed in version 9.0
         *             Old-Style 2-dimensional array given. Retained for (some) backwards-compatibility.
         *             Use `setValue()` instead and wrap the value inside a RuleValueList if necessary.
         */
        public function setValues(array $aSpaceSeparatedValues)
        {
        }
        /**
         * @return array<int, array<int, RuleValueList>>
         *
         * @deprecated will be removed in version 9.0
         *             Old-Style 2-dimensional array returned. Retained for (some) backwards-compatibility.
         *             Use `getValue()` instead and check for the existence of a (nested set of) ValueList object(s).
         */
        public function getValues()
        {
        }
        /**
         * Adds a value to the existing value. Value will be appended if a `RuleValueList` exists of the given type.
         * Otherwise, the existing value will be wrapped by one.
         *
         * @param RuleValueList|array<int, RuleValueList> $mValue
         * @param string $sType
         *
         * @return void
         */
        public function addValue($mValue, $sType = ' ')
        {
        }
        /**
         * @param int $iModifier
         *
         * @return void
         *
         * @deprecated since V8.8.0, will be removed in V9.0
         */
        public function addIeHack($iModifier)
        {
        }
        /**
         * @param array<int, int> $aModifiers
         *
         * @return void
         *
         * @deprecated since V8.8.0, will be removed in V9.0
         */
        public function setIeHack(array $aModifiers)
        {
        }
        /**
         * @return array<int, int>
         *
         * @deprecated since V8.8.0, will be removed in V9.0
         */
        public function getIeHack()
        {
        }
        /**
         * @param bool $bIsImportant
         *
         * @return void
         */
        public function setIsImportant($bIsImportant)
        {
        }
        /**
         * @return bool
         */
        public function getIsImportant()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<array-key, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<array-key, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\RuleSet {
    /**
     * This class is a container for individual 'Rule's.
     *
     * The most common form of a rule set is one constrained by a selector, i.e., a `DeclarationBlock`.
     * However, unknown `AtRule`s (like `@font-face`) are rule sets as well.
     *
     * If you want to manipulate a `RuleSet`, use the methods `addRule(Rule $rule)`, `getRules()` and `removeRule($rule)`
     * (which accepts either a `Rule` or a rule name; optionally suffixed by a dash to remove all related rules).
     */
    abstract class RuleSet implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSElement, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Comment\Commentable, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * the rules in this rule set, using the property name as the key,
         * with potentially multiple rules per property name.
         *
         * @var array<string, array<int<0, max>, Rule>>
         */
        private $aRules;
        /**
         * @var array<array-key, Comment>
         *
         * @internal since 8.8.0
         */
        protected $aComments;
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @return void
         *
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         *
         * @internal since V8.8.0
         */
        public static function parseRuleSet(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\RuleSet\RuleSet $oRuleSet)
        {
        }
        /**
         * @param Rule|null $oSibling
         *
         * @return void
         */
        public function addRule(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Rule\Rule $oRule, $oSibling = null)
        {
        }
        /**
         * Returns all rules matching the given rule name
         *
         * @example $oRuleSet->getRules('font') // returns array(0 => $oRule, …) or array().
         *
         * @example $oRuleSet->getRules('font-')
         *          //returns an array of all rules either beginning with font- or matching font.
         *
         * @param Rule|string|null $mRule
         *        Pattern to search for. If null, returns all rules.
         *        If the pattern ends with a dash, all rules starting with the pattern are returned
         *        as well as one matching the pattern with the dash excluded.
         *        Passing a `Rule` for this parameter is deprecated in version 8.9.0, and will not work from v9.0.
         *        Call `getRules($rule->getRule())` instead.
         *
         * @return array<int, Rule>
         */
        public function getRules($mRule = null)
        {
        }
        /**
         * Overrides all the rules of this set.
         *
         * @param array<array-key, Rule> $aRules The rules to override with.
         *
         * @return void
         */
        public function setRules(array $aRules)
        {
        }
        /**
         * Returns all rules matching the given pattern and returns them in an associative array with the rule’s name
         * as keys. This method exists mainly for backwards-compatibility and is really only partially useful.
         *
         * Note: This method loses some information: Calling this (with an argument of `background-`) on a declaration block
         * like `{ background-color: green; background-color; rgba(0, 127, 0, 0.7); }` will only yield an associative array
         * containing the rgba-valued rule while `getRules()` would yield an indexed array containing both.
         *
         * @param Rule|string|null $mRule $mRule
         *        Pattern to search for. If null, returns all rules. If the pattern ends with a dash,
         *        all rules starting with the pattern are returned as well as one matching the pattern with the dash
         *        excluded.
         *        Passing a `Rule` for this parameter is deprecated in version 8.9.0, and will not work from v9.0.
         *        Call `getRulesAssoc($rule->getRule())` instead.
         *
         * @return array<string, Rule>
         */
        public function getRulesAssoc($mRule = null)
        {
        }
        /**
         * Removes a `Rule` from this `RuleSet` by identity.
         *
         * @param Rule|string|null $mRule
         *        `Rule` to remove.
         *        Passing a `string` or `null` is deprecated in version 8.9.0, and will no longer work from v9.0.
         *        Use `removeMatchingRules()` or `removeAllRules()` instead.
         */
        public function removeRule($mRule)
        {
        }
        /**
         * Removes rules by property name or search pattern.
         *
         * @param string $searchPattern
         *        pattern to remove.
         *        If the pattern ends in a dash,
         *        all rules starting with the pattern are removed as well as one matching the pattern with the dash
         *        excluded.
         */
        public function removeMatchingRules($searchPattern)
        {
        }
        public function removeAllRules()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @return string
         */
        protected function renderRules(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\OutputFormat $oOutputFormat)
        {
        }
        /**
         * @param array<string, Comment> $aComments
         *
         * @return void
         */
        public function addComments(array $aComments)
        {
        }
        /**
         * @return array<string, Comment>
         */
        public function getComments()
        {
        }
        /**
         * @param array<string, Comment> $aComments
         *
         * @return void
         */
        public function setComments(array $aComments)
        {
        }
    }
    /**
     * This class represents rule sets for generic at-rules which are not covered by specific classes, i.e., not
     * `@import`, `@charset` or `@media`.
     *
     * A common example for this is `@font-face`.
     */
    class AtRuleSet extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\RuleSet\RuleSet implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Property\AtRule
    {
        /**
         * @var string
         */
        private $sType;
        /**
         * @var string
         */
        private $sArgs;
        /**
         * @param string $sType
         * @param string $sArgs
         * @param int $iLineNo
         */
        public function __construct($sType, $sArgs = '', $iLineNo = 0)
        {
        }
        /**
         * @return string
         */
        public function atRuleName()
        {
        }
        /**
         * @return string
         */
        public function atRuleArgs()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * This class represents a `RuleSet` constrained by a `Selector`.
     *
     * It contains an array of selector objects (comma-separated in the CSS) as well as the rules to be applied to the
     * matching elements.
     *
     * Declaration blocks usually appear directly inside a `Document` or another `CSSList` (mostly a `MediaQuery`).
     */
    class DeclarationBlock extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\RuleSet\RuleSet
    {
        /**
         * @var array<int, Selector|string>
         */
        private $aSelectors;
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @param CSSList|null $oList
         *
         * @return DeclarationBlock|false
         *
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $oList = null)
        {
        }
        /**
         * @param array<int, Selector|string>|string $mSelector
         * @param CSSList|null $oList
         *
         * @throws UnexpectedTokenException
         */
        public function setSelectors($mSelector, $oList = null)
        {
        }
        /**
         * Remove one of the selectors of the block.
         *
         * @param Selector|string $mSelector
         *
         * @return bool
         */
        public function removeSelector($mSelector)
        {
        }
        /**
         * @return array<int, Selector|string>
         *
         * @deprecated will be removed in version 9.0; use `getSelectors()` instead
         */
        public function getSelector()
        {
        }
        /**
         * @param Selector|string $mSelector
         * @param CSSList|null $oList
         *
         * @return void
         *
         * @deprecated will be removed in version 9.0; use `setSelectors()` instead
         */
        public function setSelector($mSelector, $oList = null)
        {
        }
        /**
         * @return array<int, Selector|string>
         */
        public function getSelectors()
        {
        }
        /**
         * Splits shorthand declarations (e.g. `margin` or `font`) into their constituent parts.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandShorthands()
        {
        }
        /**
         * Creates shorthand declarations (e.g. `margin` or `font`) whenever possible.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createShorthands()
        {
        }
        /**
         * Splits shorthand border declarations (e.g. `border: 1px red;`).
         *
         * Additional splitting happens in expandDimensionsShorthand.
         *
         * Multiple borders are not yet supported as of 3.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandBorderShorthand()
        {
        }
        /**
         * Splits shorthand dimensional declarations (e.g. `margin: 0px auto;`)
         * into their constituent parts.
         *
         * Handles `margin`, `padding`, `border-color`, `border-style` and `border-width`.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandDimensionsShorthand()
        {
        }
        /**
         * Converts shorthand font declarations
         * (e.g. `font: 300 italic 11px/14px verdana, helvetica, sans-serif;`)
         * into their constituent parts.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandFontShorthand()
        {
        }
        /**
         * Converts shorthand background declarations
         * (e.g. `background: url("chess.png") gray 50% repeat fixed;`)
         * into their constituent parts.
         *
         * @see http://www.w3.org/TR/21/colors.html#propdef-background
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandBackgroundShorthand()
        {
        }
        /**
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function expandListStyleShorthand()
        {
        }
        /**
         * @param array<array-key, string> $aProperties
         * @param string $sShorthand
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createShorthandProperties(array $aProperties, $sShorthand)
        {
        }
        /**
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createBackgroundShorthand()
        {
        }
        /**
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createListStyleShorthand()
        {
        }
        /**
         * Combines `border-color`, `border-style` and `border-width` into `border`.
         *
         * Should be run after `create_dimensions_shorthand`!
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createBorderShorthand()
        {
        }
        /**
         * Looks for long format CSS dimensional properties
         * (margin, padding, border-color, border-style and border-width)
         * and converts them into shorthand CSS properties.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createDimensionsShorthand()
        {
        }
        /**
         * Looks for long format CSS font properties (e.g. `font-weight`) and
         * tries to convert them into a shorthand CSS `font` property.
         *
         * At least `font-size` AND `font-family` must be present in order to create a shorthand declaration.
         *
         * @return void
         *
         * @deprecated since 8.7.0, will be removed without substitution in version 9.0 in #511
         */
        public function createFontShorthand()
        {
        }
        /**
         * @return string
         *
         * @throws OutputException
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         *
         * @throws OutputException
         */
        public function render($oOutputFormat)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS {
    /**
     * Parser settings class.
     *
     * Configure parser behaviour here.
     */
    class Settings
    {
        /**
         * Multi-byte string support.
         *
         * If `true` (`mbstring` extension must be enabled), will use (slower) `mb_strlen`, `mb_convert_case`, `mb_substr`
         * and `mb_strpos` functions. Otherwise, the normal (ASCII-Only) functions will be used.
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bMultibyteSupport;
        /**
         * The default charset for the CSS if no `@charset` declaration is found. Defaults to utf-8.
         *
         * @var string
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $sDefaultCharset = 'utf-8';
        /**
         * Whether the parser silently ignore invalid rules instead of choking on them.
         *
         * @var bool
         *
         * @internal since 8.8.0, will be made private in 9.0.0
         */
        public $bLenientParsing = true;
        private function __construct()
        {
        }
        /**
         * @return self new instance
         */
        public static function create()
        {
        }
        /**
         * Enables/disables multi-byte string support.
         *
         * If `true` (`mbstring` extension must be enabled), will use (slower) `mb_strlen`, `mb_convert_case`, `mb_substr`
         * and `mb_strpos` functions. Otherwise, the normal (ASCII-Only) functions will be used.
         *
         * @param bool $bMultibyteSupport
         *
         * @return self fluent interface
         */
        public function withMultibyteSupport($bMultibyteSupport = true)
        {
        }
        /**
         * Sets the charset to be used if the CSS does not contain an `@charset` declaration.
         *
         * @param string $sDefaultCharset
         *
         * @return self fluent interface
         */
        public function withDefaultCharset($sDefaultCharset)
        {
        }
        /**
         * Configures whether the parser should silently ignore invalid rules.
         *
         * @param bool $bLenientParsing
         *
         * @return self fluent interface
         */
        public function withLenientParsing($bLenientParsing = true)
        {
        }
        /**
         * Configures the parser to choke on invalid rules.
         *
         * @return self fluent interface
         */
        public function beStrict()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value {
    /**
     * Abstract base class for specific classes of CSS values: `Size`, `Color`, `CSSString` and `URL`, and another
     * abstract subclass `ValueList`.
     */
    abstract class Value implements \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\CSSElement, \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Positionable
    {
        use \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Position\Position;
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @param array<array-key, string> $aListDelimiters
         *
         * @return RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string
         *
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         *
         * @internal since V8.8.0
         */
        public static function parseValue(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, array $aListDelimiters = [])
        {
        }
        /**
         * @param bool $bIgnoreCase
         *
         * @return CSSFunction|string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parseIdentifierOrFunction(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $bIgnoreCase = false)
        {
        }
        /**
         * @return CSSFunction|CSSString|LineName|Size|URL|string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         * @throws SourceException
         *
         * @internal since V8.8.0
         */
        public static function parsePrimitiveValue(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @return CSSFunction
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        private static function parseMicrosoftFilter(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @return string
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         */
        private static function parseUnicodeRangeValue(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
    }
    /**
     * A `ValueList` represents a lists of `Value`s, separated by some separation character
     * (mostly `,`, whitespace, or `/`).
     *
     * There are two types of `ValueList`s: `RuleValueList` and `CSSFunction`
     */
    abstract class ValueList extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\Value
    {
        /**
         * @var array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string>
         *
         * @internal since 8.8.0
         */
        protected $aComponents;
        /**
         * @var string
         *
         * @internal since 8.8.0
         */
        protected $sSeparator;
        /**
         * phpcs:ignore Generic.Files.LineLength
         * @param array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string>|RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string $aComponents
         * @param string $sSeparator
         * @param int $iLineNo
         */
        public function __construct($aComponents = [], $sSeparator = ',', $iLineNo = 0)
        {
        }
        /**
         * @param RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string $mComponent
         *
         * @return void
         */
        public function addListComponent($mComponent)
        {
        }
        /**
         * @return array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string>
         */
        public function getListComponents()
        {
        }
        /**
         * @param array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string> $aComponents
         *
         * @return void
         */
        public function setListComponents(array $aComponents)
        {
        }
        /**
         * @return string
         */
        public function getListSeparator()
        {
        }
        /**
         * @param string $sSeparator
         *
         * @return void
         */
        public function setListSeparator($sSeparator)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * A `CSSFunction` represents a special kind of value that also contains a function name and where the values are the
     * function’s arguments. It also handles equals-sign-separated argument lists like `filter: alpha(opacity=90);`.
     */
    class CSSFunction extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\ValueList
    {
        /**
         * @var string
         *
         * @internal since 8.8.0
         */
        protected $sName;
        /**
         * @param string $sName
         * @param RuleValueList|array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string> $aArguments
         * @param string $sSeparator
         * @param int $iLineNo
         */
        public function __construct($sName, $aArguments, $sSeparator = ',', $iLineNo = 0)
        {
        }
        /**
         * @param ParserState $oParserState
         * @param bool $bIgnoreCase
         *
         * @return CSSFunction
         *
         * @throws SourceException
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $bIgnoreCase = false)
        {
        }
        /**
         * @return string
         */
        public function getName()
        {
        }
        /**
         * @param string $sName
         *
         * @return void
         */
        public function setName($sName)
        {
        }
        /**
         * @return array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string>
         */
        public function getArguments()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    abstract class PrimitiveValue extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\Value
    {
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
    }
    /**
     * This class is a wrapper for quoted strings to distinguish them from keywords.
     *
     * `CSSString`s always output with double quotes.
     */
    class CSSString extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\PrimitiveValue
    {
        /**
         * @var string
         */
        private $sString;
        /**
         * @param string $sString
         * @param int $iLineNo
         */
        public function __construct($sString, $iLineNo = 0)
        {
        }
        /**
         * @return CSSString
         *
         * @throws SourceException
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @param string $sString
         *
         * @return void
         */
        public function setString($sString)
        {
        }
        /**
         * @return string
         */
        public function getString()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * Support for `-webkit-calc` and `-moz-calc` is deprecated in version 8.8.0, and will be removed in version 9.0.0.
     */
    class CalcFunction extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\CSSFunction
    {
        /**
         * @var int
         *
         * @internal
         */
        const T_OPERAND = 1;
        /**
         * @var int
         *
         * @internal
         */
        const T_OPERATOR = 2;
        /**
         * @param ParserState $oParserState
         * @param bool $bIgnoreCase
         *
         * @return CalcFunction
         *
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $bIgnoreCase = false)
        {
        }
    }
    /**
     * This class is used to represent all multivalued rules like `font: bold 12px/3 Helvetica, Verdana, sans-serif;`
     * (where the value would be a whitespace-separated list of the primitive value `bold`, a slash-separated list
     * and a comma-separated list).
     */
    class RuleValueList extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\ValueList
    {
        /**
         * @param string $sSeparator
         * @param int $iLineNo
         */
        public function __construct($sSeparator = ',', $iLineNo = 0)
        {
        }
    }
    class CalcRuleValueList extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\RuleValueList
    {
        /**
         * @param int $iLineNo
         */
        public function __construct($iLineNo = 0)
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * `Color's can be input in the form #rrggbb, #rgb or schema(val1, val2, …) but are always stored as an array of
     * ('s' => val1, 'c' => val2, 'h' => val3, …) and output in the second form.
     */
    class Color extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\CSSFunction
    {
        /**
         * @param array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string> $aColor
         * @param int $iLineNo
         */
        public function __construct(array $aColor, $iLineNo = 0)
        {
        }
        /**
         * @param ParserState $oParserState
         * @param bool $bIgnoreCase
         *
         * @return Color|CSSFunction
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $bIgnoreCase = false)
        {
        }
        /**
         * @param float $fVal
         * @param float $fFromMin
         * @param float $fFromMax
         * @param float $fToMin
         * @param float $fToMax
         *
         * @return float
         */
        private static function mapRange($fVal, $fFromMin, $fFromMax, $fToMin, $fToMax)
        {
        }
        /**
         * @return array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string>
         */
        public function getColor()
        {
        }
        /**
         * @param array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string> $aColor
         *
         * @return void
         */
        public function setColor(array $aColor)
        {
        }
        /**
         * @return string
         */
        public function getColorDescription()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    class LineName extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\ValueList
    {
        /**
         * @param array<int, RuleValueList|CSSFunction|CSSString|LineName|Size|URL|string> $aComponents
         * @param int $iLineNo
         */
        public function __construct(array $aComponents = [], $iLineNo = 0)
        {
        }
        /**
         * @return LineName
         *
         * @throws UnexpectedTokenException
         * @throws UnexpectedEOFException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * A `Size` consists of a numeric `size` value and a unit.
     */
    class Size extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\PrimitiveValue
    {
        /**
         * vh/vw/vm(ax)/vmin/rem are absolute insofar as they don’t scale to the immediate parent (only the viewport)
         *
         * @var array<int, string>
         *
         * @internal
         */
        const ABSOLUTE_SIZE_UNITS = ['px', 'pt', 'pc', 'cm', 'mm', 'mozmm', 'in', 'vh', 'dvh', 'svh', 'lvh', 'vw', 'vmin', 'vmax', 'rem'];
        /**
         * @var array<int, string>
         *
         * @internal
         */
        const RELATIVE_SIZE_UNITS = ['%', 'em', 'ex', 'ch', 'fr'];
        /**
         * @var array<int, string>
         *
         * @internal
         */
        const NON_SIZE_UNITS = ['deg', 'grad', 'rad', 's', 'ms', 'turn', 'Hz', 'kHz'];
        /**
         * @var array<int, array<string, string>>|null
         */
        private static $SIZE_UNITS = null;
        /**
         * @var float
         */
        private $fSize;
        /**
         * @var string|null
         */
        private $sUnit;
        /**
         * @var bool
         */
        private $bIsColorComponent;
        /**
         * @param float|int|string $fSize
         * @param string|null $sUnit
         * @param bool $bIsColorComponent
         * @param int $iLineNo
         */
        public function __construct($fSize, $sUnit = null, $bIsColorComponent = false, $iLineNo = 0)
        {
        }
        /**
         * @param bool $bIsColorComponent
         *
         * @return Size
         *
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState, $bIsColorComponent = false)
        {
        }
        /**
         * @return array<int, array<string, string>>
         */
        private static function getSizeUnits()
        {
        }
        /**
         * @param string $sUnit
         *
         * @return void
         */
        public function setUnit($sUnit)
        {
        }
        /**
         * @return string|null
         */
        public function getUnit()
        {
        }
        /**
         * @param float|int|string $fSize
         */
        public function setSize($fSize)
        {
        }
        /**
         * @return float
         */
        public function getSize()
        {
        }
        /**
         * @return bool
         */
        public function isColorComponent()
        {
        }
        /**
         * Returns whether the number stored in this Size really represents a size (as in a length of something on screen).
         *
         * @return false if the unit an angle, a duration, a frequency or the number is a component in a Color object.
         */
        public function isSize()
        {
        }
        /**
         * @return bool
         */
        public function isRelative()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
    /**
     * This class represents URLs in CSS. `URL`s always output in `URL("")` notation.
     */
    class URL extends \Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\PrimitiveValue
    {
        /**
         * @var CSSString
         */
        private $oURL;
        /**
         * @param int $iLineNo
         */
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\CSSString $oURL, $iLineNo = 0)
        {
        }
        /**
         * @return URL
         *
         * @throws SourceException
         * @throws UnexpectedEOFException
         * @throws UnexpectedTokenException
         *
         * @internal since V8.8.0
         */
        public static function parse(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Parsing\ParserState $oParserState)
        {
        }
        /**
         * @return void
         */
        public function setURL(\Automattic\WooCommerce\EmailEditorVendor\Sabberworm\CSS\Value\CSSString $oURL)
        {
        }
        /**
         * @return CSSString
         */
        public function getURL()
        {
        }
        /**
         * @return string
         *
         * @deprecated in V8.8.0, will be removed in V9.0.0. Use `render` instead.
         */
        public function __toString()
        {
        }
        /**
         * @param OutputFormat|null $oOutputFormat
         *
         * @return string
         */
        public function render($oOutputFormat)
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector {
    /**
     * CssSelectorConverter is the main entry point of the component and can convert CSS
     * selectors to XPath expressions.
     *
     * @author Christophe Coevoet <stof@notk.org>
     */
    class CssSelectorConverter
    {
        private $translator;
        private $cache;
        /**
         * Maximum number of cached items per prefix before LRU eviction kicks in.
         *
         * @var int
         */
        public static $maxCachedItems = 200;
        private static $xmlCache = [];
        private static $htmlCache = [];
        /**
         * @param bool $html Whether HTML support should be enabled. Disable it for XML documents
         */
        public function __construct(bool $html = true)
        {
        }
        /**
         * Translates a CSS expression to its XPath equivalent.
         *
         * Optionally, a prefix can be added to the resulting XPath
         * expression with the $prefix parameter.
         *
         * @return string
         */
        public function toXPath(string $cssExpr, string $prefix = 'descendant-or-self::')
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Exception {
    /**
     * Interface for exceptions.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     */
    interface ExceptionInterface extends \Throwable
    {
    }
    /**
     * ParseException is thrown when a CSS selector syntax is not valid.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Fabien Potencier <fabien@symfony.com>
     */
    class ParseException extends \Exception implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Exception\ExceptionInterface
    {
    }
    /**
     * ParseException is thrown when a CSS selector syntax is not valid.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     */
    class ExpressionErrorException extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Exception\ParseException
    {
    }
    /**
     * ParseException is thrown when a CSS selector syntax is not valid.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     */
    class InternalErrorException extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Exception\ParseException
    {
    }
    /**
     * ParseException is thrown when a CSS selector syntax is not valid.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     */
    class SyntaxErrorException extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Exception\ParseException
    {
        /**
         * @return self
         */
        public static function unexpectedToken(string $expectedValue, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Token $foundToken)
        {
        }
        /**
         * @return self
         */
        public static function pseudoElementFound(string $pseudoElement, string $unexpectedLocation)
        {
        }
        /**
         * @return self
         */
        public static function unclosedString(int $position)
        {
        }
        /**
         * @return self
         */
        public static function nestedNot()
        {
        }
        /**
         * @return self
         */
        public static function stringAsFunctionArgument()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node {
    /**
     * Interface for nodes.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    interface NodeInterface
    {
        public function getNodeName(): string;
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity;
        public function __toString(): string;
    }
    /**
     * Abstract base node class.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    abstract class AbstractNode implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
    {
        /**
         * @var string
         */
        private $nodeName;
        public function getNodeName(): string
        {
        }
    }
    /**
     * Represents a "<selector>[<namespace>|<attribute> <operator> <value>]" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class AttributeNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $namespace;
        private $attribute;
        private $operator;
        private $value;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, ?string $namespace, string $attribute, string $operator, ?string $value)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getNamespace(): ?string
        {
        }
        public function getAttribute(): string
        {
        }
        public function getOperator(): string
        {
        }
        public function getValue(): ?string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>.<name>" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class ClassNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $name;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, string $name)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getName(): string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a combined node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class CombinedSelectorNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $combinator;
        private $subSelector;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, string $combinator, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $subSelector)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getCombinator(): string
        {
        }
        public function getSubSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<namespace>|<element>" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class ElementNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $namespace;
        private $element;
        public function __construct(?string $namespace = null, ?string $element = null)
        {
        }
        public function getNamespace(): ?string
        {
        }
        public function getElement(): ?string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>:<name>(<arguments>)" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class FunctionNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $name;
        private $arguments;
        /**
         * @param Token[] $arguments
         */
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, string $name, array $arguments = [])
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getName(): string
        {
        }
        /**
         * @return Token[]
         */
        public function getArguments(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>#<id>" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class HashNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $id;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, string $id)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getId(): string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>:not(<identifier>)" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class NegationNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $subSelector;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $subSelector)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getSubSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>:<identifier>" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class PseudoNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $selector;
        private $identifier;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, string $identifier)
        {
        }
        public function getSelector(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getIdentifier(): string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a "<selector>(::|:)<pseudoElement>" node.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class SelectorNode extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AbstractNode
    {
        private $tree;
        private $pseudoElement;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $tree, ?string $pseudoElement = null)
        {
        }
        public function getTree(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface
        {
        }
        public function getPseudoElement(): ?string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getSpecificity(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\Specificity
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * Represents a node specificity.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @see http://www.w3.org/TR/selectors/#specificity
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Specificity
    {
        public const A_FACTOR = 100;
        public const B_FACTOR = 10;
        public const C_FACTOR = 1;
        private $a;
        private $b;
        private $c;
        public function __construct(int $a, int $b, int $c)
        {
        }
        public function plus(self $specificity): self
        {
        }
        public function getValue(): int
        {
        }
        /**
         * Returns -1 if the object specificity is lower than the argument,
         * 0 if they are equal, and 1 if the argument is lower.
         */
        public function compareTo(self $specificity): int
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler {
    /**
     * CSS selector handler interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    interface HandlerInterface
    {
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool;
    }
    /**
     * CSS selector comment handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class CommentHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
    /**
     * CSS selector comment handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class HashHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        private $patterns;
        private $escaping;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerPatterns $patterns, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerEscaping $escaping)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
    /**
     * CSS selector comment handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class IdentifierHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        private $patterns;
        private $escaping;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerPatterns $patterns, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerEscaping $escaping)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
    /**
     * CSS selector comment handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class NumberHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        private $patterns;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerPatterns $patterns)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
    /**
     * CSS selector comment handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class StringHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        private $patterns;
        private $escaping;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerPatterns $patterns, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerEscaping $escaping)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
    /**
     * CSS selector whitespace handler.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class WhitespaceHandler implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Handler\HandlerInterface
    {
        /**
         * {@inheritdoc}
         */
        public function handle(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): bool
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser {
    /**
     * CSS selector parser interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    interface ParserInterface
    {
        /**
         * Parses given selector source into an array of tokens.
         *
         * @return SelectorNode[]
         */
        public function parse(string $source): array;
    }
    /**
     * CSS selector parser.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Parser implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface
    {
        private $tokenizer;
        public function __construct(?\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\Tokenizer $tokenizer = null)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function parse(string $source): array
        {
        }
        /**
         * Parses the arguments for ":nth-child()" and friends.
         *
         * @param Token[] $tokens
         *
         * @throws SyntaxErrorException
         */
        public static function parseSeries(array $tokens): array
        {
        }
        private function parseSelectorList(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): array
        {
        }
        private function parserSelectorNode(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\SelectorNode
        {
        }
        /**
         * Parses next simple node (hash, class, pseudo, negation).
         *
         * @throws SyntaxErrorException
         */
        private function parseSimpleSelector(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream, bool $insideNegation = false): array
        {
        }
        private function parseElementNode(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\ElementNode
        {
        }
        private function parseAttributeNode(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $selector, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream $stream): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AttributeNode
        {
        }
    }
    /**
     * CSS selector reader.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Reader
    {
        private $source;
        private $length;
        private $position = 0;
        public function __construct(string $source)
        {
        }
        public function isEOF(): bool
        {
        }
        public function getPosition(): int
        {
        }
        public function getRemainingLength(): int
        {
        }
        public function getSubstring(int $length, int $offset = 0): string
        {
        }
        public function getOffset(string $string)
        {
        }
        /**
         * @return array|false
         */
        public function findPattern(string $pattern)
        {
        }
        public function moveForward(int $length)
        {
        }
        public function moveToEnd()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Shortcut {
    /**
     * CSS selector class parser shortcut.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class ClassParser implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface
    {
        /**
         * {@inheritdoc}
         */
        public function parse(string $source): array
        {
        }
    }
    /**
     * CSS selector element parser shortcut.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class ElementParser implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface
    {
        /**
         * {@inheritdoc}
         */
        public function parse(string $source): array
        {
        }
    }
    /**
     * CSS selector class parser shortcut.
     *
     * This shortcut ensure compatibility with previous version.
     * - The parser fails to parse an empty string.
     * - In the previous version, an empty string matches each tags.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class EmptyStringParser implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface
    {
        /**
         * {@inheritdoc}
         */
        public function parse(string $source): array
        {
        }
    }
    /**
     * CSS selector hash parser shortcut.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class HashParser implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface
    {
        /**
         * {@inheritdoc}
         */
        public function parse(string $source): array
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser {
    /**
     * CSS selector token.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Token
    {
        public const TYPE_FILE_END = 'eof';
        public const TYPE_DELIMITER = 'delimiter';
        public const TYPE_WHITESPACE = 'whitespace';
        public const TYPE_IDENTIFIER = 'identifier';
        public const TYPE_HASH = 'hash';
        public const TYPE_NUMBER = 'number';
        public const TYPE_STRING = 'string';
        private $type;
        private $value;
        private $position;
        public function __construct(?string $type, ?string $value, ?int $position)
        {
        }
        public function getType(): ?int
        {
        }
        public function getValue(): ?string
        {
        }
        public function getPosition(): ?int
        {
        }
        public function isFileEnd(): bool
        {
        }
        public function isDelimiter(array $values = []): bool
        {
        }
        public function isWhitespace(): bool
        {
        }
        public function isIdentifier(): bool
        {
        }
        public function isHash(): bool
        {
        }
        public function isNumber(): bool
        {
        }
        public function isString(): bool
        {
        }
        public function __toString(): string
        {
        }
    }
    /**
     * CSS selector token stream.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class TokenStream
    {
        /**
         * @var Token[]
         */
        private $tokens = [];
        /**
         * @var Token[]
         */
        private $used = [];
        /**
         * @var int
         */
        private $cursor = 0;
        /**
         * @var Token|null
         */
        private $peeked;
        /**
         * @var bool
         */
        private $peeking = false;
        /**
         * Pushes a token.
         *
         * @return $this
         */
        public function push(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Token $token): self
        {
        }
        /**
         * Freezes stream.
         *
         * @return $this
         */
        public function freeze(): self
        {
        }
        /**
         * Returns next token.
         *
         * @throws InternalErrorException If there is no more token
         */
        public function getNext(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Token
        {
        }
        /**
         * Returns peeked token.
         */
        public function getPeek(): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Token
        {
        }
        /**
         * Returns used tokens.
         *
         * @return Token[]
         */
        public function getUsed(): array
        {
        }
        /**
         * Returns next identifier token.
         *
         * @throws SyntaxErrorException If next token is not an identifier
         */
        public function getNextIdentifier(): string
        {
        }
        /**
         * Returns next identifier or null if star delimiter token is found.
         *
         * @throws SyntaxErrorException If next token is not an identifier or a star delimiter
         */
        public function getNextIdentifierOrStar(): ?string
        {
        }
        /**
         * Skips next whitespace if any.
         */
        public function skipWhitespace()
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer {
    /**
     * CSS selector tokenizer.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Tokenizer
    {
        /**
         * @var Handler\HandlerInterface[]
         */
        private $handlers;
        public function __construct()
        {
        }
        /**
         * Tokenize selector source code.
         */
        public function tokenize(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Reader $reader): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\TokenStream
        {
        }
    }
    /**
     * CSS selector tokenizer escaping applier.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class TokenizerEscaping
    {
        private $patterns;
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\Tokenizer\TokenizerPatterns $patterns)
        {
        }
        public function escapeUnicode(string $value): string
        {
        }
        public function escapeUnicodeAndNewLine(string $value): string
        {
        }
        private function replaceUnicodeSequences(string $value): string
        {
        }
    }
    /**
     * CSS selector tokenizer patterns builder.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class TokenizerPatterns
    {
        private $unicodeEscapePattern;
        private $simpleEscapePattern;
        private $newLineEscapePattern;
        private $escapePattern;
        private $stringEscapePattern;
        private $nonAsciiPattern;
        private $nmCharPattern;
        private $nmStartPattern;
        private $identifierPattern;
        private $hashPattern;
        private $numberPattern;
        private $quotedStringPattern;
        public function __construct()
        {
        }
        public function getNewLineEscapePattern(): string
        {
        }
        public function getSimpleEscapePattern(): string
        {
        }
        public function getUnicodeEscapePattern(): string
        {
        }
        public function getIdentifierPattern(): string
        {
        }
        public function getHashPattern(): string
        {
        }
        public function getNumberPattern(): string
        {
        }
        public function getQuotedStringPattern(string $quote): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension {
    /**
     * XPath expression translator extension interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    interface ExtensionInterface
    {
        /**
         * Returns node translators.
         *
         * These callables will receive the node as first argument and the translator as second argument.
         *
         * @return callable[]
         */
        public function getNodeTranslators(): array;
        /**
         * Returns combination translators.
         *
         * @return callable[]
         */
        public function getCombinationTranslators(): array;
        /**
         * Returns function translators.
         *
         * @return callable[]
         */
        public function getFunctionTranslators(): array;
        /**
         * Returns pseudo-class translators.
         *
         * @return callable[]
         */
        public function getPseudoClassTranslators(): array;
        /**
         * Returns attribute operation translators.
         *
         * @return callable[]
         */
        public function getAttributeMatchingTranslators(): array;
        /**
         * Returns extension name.
         */
        public function getName(): string;
    }
    /**
     * XPath expression translator abstract extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    abstract class AbstractExtension implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\ExtensionInterface
    {
        /**
         * {@inheritdoc}
         */
        public function getNodeTranslators(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getCombinationTranslators(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getFunctionTranslators(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getPseudoClassTranslators(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getAttributeMatchingTranslators(): array
        {
        }
    }
    /**
     * XPath expression translator attribute extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class AttributeMatchingExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        /**
         * {@inheritdoc}
         */
        public function getAttributeMatchingTranslators(): array
        {
        }
        public function translateExists(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateEquals(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateIncludes(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateDashMatch(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translatePrefixMatch(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateSuffixMatch(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateSubstringMatch(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateDifferent(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
    }
    /**
     * XPath expression translator combination extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class CombinationExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        /**
         * {@inheritdoc}
         */
        public function getCombinationTranslators(): array
        {
        }
        public function translateDescendant(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $combinedXpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $combinedXpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateDirectAdjacent(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $combinedXpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateIndirectAdjacent(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $combinedXpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
    }
    /**
     * XPath expression translator function extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class FunctionExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        /**
         * {@inheritdoc}
         */
        public function getFunctionTranslators(): array
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateNthChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function, bool $last = false, bool $addNameTest = true): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateNthLastChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateNthOfType(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateNthLastOfType(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateContains(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateLang(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
    }
    /**
     * XPath expression translator HTML extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class HtmlExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        public function __construct(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator)
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getPseudoClassTranslators(): array
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getFunctionTranslators(): array
        {
        }
        public function translateChecked(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateLink(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateDisabled(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateEnabled(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateLang(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateSelected(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateInvalid(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateHover(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateVisited(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
    }
    /**
     * XPath expression translator node extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class NodeExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        public const ELEMENT_NAME_IN_LOWER_CASE = 1;
        public const ATTRIBUTE_NAME_IN_LOWER_CASE = 2;
        public const ATTRIBUTE_VALUE_IN_LOWER_CASE = 4;
        private $flags;
        public function __construct(int $flags = 0)
        {
        }
        /**
         * @return $this
         */
        public function setFlag(int $flag, bool $on): self
        {
        }
        public function hasFlag(int $flag): bool
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getNodeTranslators(): array
        {
        }
        public function translateSelector(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\SelectorNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateCombinedSelector(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\CombinedSelectorNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateNegation(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NegationNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateFunction(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translatePseudo(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\PseudoNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateAttribute(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\AttributeNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateClass(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\ClassNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateHash(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\HashNode $node, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Translator $translator): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateElement(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\ElementNode $node): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
        private function isSafeName(string $name): bool
        {
        }
    }
    /**
     * XPath expression translator pseudo-class extension.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class PseudoClassExtension extends \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\AbstractExtension
    {
        /**
         * {@inheritdoc}
         */
        public function getPseudoClassTranslators(): array
        {
        }
        public function translateRoot(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateFirstChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateLastChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateFirstOfType(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function translateLastOfType(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateOnlyChild(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateOnlyOfType(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        public function translateEmpty(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * {@inheritdoc}
         */
        public function getName(): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath {
    /**
     * XPath expression translator interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    interface TranslatorInterface
    {
        /**
         * Translates a CSS selector to an XPath expression.
         */
        public function cssToXPath(string $cssExpr, string $prefix = 'descendant-or-self::'): string;
        /**
         * Translates a parsed selector node to an XPath expression.
         */
        public function selectorToXPath(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\SelectorNode $selector, string $prefix = 'descendant-or-self::'): string;
    }
    /**
     * XPath expression translator interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class Translator implements \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\TranslatorInterface
    {
        private $mainParser;
        /**
         * @var ParserInterface[]
         */
        private $shortcutParsers = [];
        /**
         * @var Extension\ExtensionInterface[]
         */
        private $extensions = [];
        private $nodeTranslators = [];
        private $combinationTranslators = [];
        private $functionTranslators = [];
        private $pseudoClassTranslators = [];
        private $attributeMatchingTranslators = [];
        public function __construct(?\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface $parser = null)
        {
        }
        public static function getXpathLiteral(string $element): string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function cssToXPath(string $cssExpr, string $prefix = 'descendant-or-self::'): string
        {
        }
        /**
         * {@inheritdoc}
         */
        public function selectorToXPath(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\SelectorNode $selector, string $prefix = 'descendant-or-self::'): string
        {
        }
        /**
         * @return $this
         */
        public function registerExtension(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\ExtensionInterface $extension): self
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function getExtension(string $name): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\Extension\ExtensionInterface
        {
        }
        /**
         * @return $this
         */
        public function registerParserShortcut(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Parser\ParserInterface $shortcut): self
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function nodeToXPath(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $node): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function addCombination(string $combiner, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\NodeInterface $combinedXpath): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function addFunction(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\Node\FunctionNode $function): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function addPseudoClass(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $pseudoClass): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @throws ExpressionErrorException
         */
        public function addAttributeMatching(\Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr $xpath, string $operator, string $attribute, ?string $value): \Automattic\WooCommerce\EmailEditorVendor\Symfony\Component\CssSelector\XPath\XPathExpr
        {
        }
        /**
         * @return SelectorNode[]
         */
        private function parseSelectors(string $css): array
        {
        }
    }
    /**
     * XPath expression translator interface.
     *
     * This component is a port of the Python cssselect library,
     * which is copyright Ian Bicking, @see https://github.com/SimonSapin/cssselect.
     *
     * @author Jean-François Simon <jeanfrancois.simon@sensiolabs.com>
     *
     * @internal
     */
    class XPathExpr
    {
        private $path;
        private $element;
        private $condition;
        public function __construct(string $path = '', string $element = '*', string $condition = '', bool $starPrefix = false)
        {
        }
        public function getElement(): string
        {
        }
        /**
         * @return $this
         */
        public function addCondition(string $condition): self
        {
        }
        public function getCondition(): string
        {
        }
        /**
         * @return $this
         */
        public function addNameTest(): self
        {
        }
        /**
         * @return $this
         */
        public function addStarPrefix(): self
        {
        }
        /**
         * Joins another XPathExpr with a combiner.
         *
         * @return $this
         */
        public function join(string $combiner, self $expr): self
        {
        }
        public function __toString(): string
        {
        }
    }
}
namespace Automattic\WooCommerce\EmailEditorVendor\Symfony\Polyfill\Php80 {
    /**
     * @author Ion Bazan <ion.bazan@gmail.com>
     * @author Nico Oelgart <nicoswd@gmail.com>
     * @author Nicolas Grekas <p@tchwork.com>
     *
     * @internal
     */
    final class Php80
    {
        public static function fdiv(float $dividend, float $divisor): float
        {
        }
        public static function get_debug_type($value): string
        {
        }
        public static function get_resource_id($res): int
        {
        }
        public static function preg_last_error_msg(): string
        {
        }
        public static function str_contains(string $haystack, string $needle): bool
        {
        }
        public static function str_starts_with(string $haystack, string $needle): bool
        {
        }
        public static function str_ends_with(string $haystack, string $needle): bool
        {
        }
    }
    /**
     * @author Fedonyuk Anton <info@ensostudio.ru>
     *
     * @internal
     */
    class PhpToken implements \Stringable
    {
        /**
         * @var int
         */
        public $id;
        /**
         * @var string
         */
        public $text;
        /**
         * @var -1|positive-int
         */
        public $line;
        /**
         * @var int
         */
        public $pos;
        /**
         * @param -1|positive-int $line
         */
        public function __construct(int $id, string $text, int $line = -1, int $position = -1)
        {
        }
        public function getTokenName(): ?string
        {
        }
        /**
         * @param int|string|array $kind
         */
        public function is($kind): bool
        {
        }
        public function isIgnorable(): bool
        {
        }
        public function __toString(): string
        {
        }
        /**
         * @return list<static>
         */
        public static function tokenize(string $code, int $flags = 0): array
        {
        }
    }
}
namespace {
    // WRCS: DEFINED_VERSION.
    // phpcs:disable Generic.Functions.OpeningFunctionBraceKernighanRitchie.ContentAfterBrace
    /**
     * Registers this version of Action Scheduler.
     */
    function action_scheduler_register_4_dot_2_dot_0()
    {
    }
    // phpcs:disable Generic.Functions.OpeningFunctionBraceKernighanRitchie.ContentAfterBrace
    /**
     * Initializes this version of Action Scheduler.
     */
    function action_scheduler_initialize_4_dot_2_dot_0()
    {
    }
    /**
     * Deprecated API functions for scheduling actions
     *
     * Functions with the wc prefix were deprecated to avoid confusion with
     * Action Scheduler being included in WooCommerce core, and it providing
     * a different set of APIs for working with the action queue.
     *
     * @package ActionScheduler
     */
    /**
     * Schedule an action to run one time.
     *
     * @param int    $timestamp When the job will run.
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     *
     * @return string The job ID
     */
    function wc_schedule_single_action($timestamp, $hook, $args = array(), $group = '')
    {
    }
    /**
     * Schedule a recurring action.
     *
     * @param int    $timestamp When the first instance of the job will run.
     * @param int    $interval_in_seconds How long to wait between runs.
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     *
     * @deprecated 2.1.0
     *
     * @return string The job ID
     */
    function wc_schedule_recurring_action($timestamp, $interval_in_seconds, $hook, $args = array(), $group = '')
    {
    }
    /**
     * Schedule an action that recurs on a cron-like schedule.
     *
     * @param int    $timestamp The schedule will start on or after this time.
     * @param string $schedule A cron-link schedule string.
     * @see http://en.wikipedia.org/wiki/Cron
     *   *    *    *    *    *    *
     *   ┬    ┬    ┬    ┬    ┬    ┬
     *   |    |    |    |    |    |
     *   |    |    |    |    |    + year [optional]
     *   |    |    |    |    +----- day of week (0 - 7) (Sunday=0 or 7)
     *   |    |    |    +---------- month (1 - 12)
     *   |    |    +--------------- day of month (1 - 31)
     *   |    +-------------------- hour (0 - 23)
     *   +------------------------- min (0 - 59)
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     *
     * @deprecated 2.1.0
     *
     * @return string The job ID
     */
    function wc_schedule_cron_action($timestamp, $schedule, $hook, $args = array(), $group = '')
    {
    }
    /**
     * Cancel the next occurrence of a job.
     *
     * @param string $hook The hook that the job will trigger.
     * @param array  $args Args that would have been passed to the job.
     * @param string $group Action's group.
     *
     * @deprecated 2.1.0
     */
    function wc_unschedule_action($hook, $args = array(), $group = '')
    {
    }
    /**
     * Get next scheduled action.
     *
     * @param string $hook Action's hook.
     * @param array  $args Action's args.
     * @param string $group Action's group.
     *
     * @deprecated 2.1.0
     *
     * @return int|bool The timestamp for the next occurrence, or false if nothing was found
     */
    function wc_next_scheduled_action($hook, $args = \null, $group = '')
    {
    }
    /**
     * Find scheduled actions
     *
     * @param array  $args Possible arguments, with their default values:
     *        'hook' => '' - the name of the action that will be triggered
     *        'args' => NULL - the args array that will be passed with the action
     *        'date' => NULL - the scheduled date of the action. Expects a DateTime object, a unix timestamp, or a string that can parsed with strtotime(). Used in UTC timezone.
     *        'date_compare' => '<=' - operator for testing "date". accepted values are '!=', '>', '>=', '<', '<=', '='
     *        'modified' => NULL - the date the action was last updated. Expects a DateTime object, a unix timestamp, or a string that can parsed with strtotime(). Used in UTC timezone.
     *        'modified_compare' => '<=' - operator for testing "modified". accepted values are '!=', '>', '>=', '<', '<=', '='
     *        'group' => '' - the group the action belongs to
     *        'status' => '' - ActionScheduler_Store::STATUS_COMPLETE or ActionScheduler_Store::STATUS_PENDING
     *        'claimed' => NULL - TRUE to find claimed actions, FALSE to find unclaimed actions, a string to find a specific claim ID
     *        'per_page' => 5 - Number of results to return
     *        'offset' => 0
     *        'orderby' => 'date' - accepted values are 'hook', 'group', 'modified', or 'date'
     *        'order' => 'ASC'.
     * @param string $return_format OBJECT, ARRAY_A, or ids.
     *
     * @deprecated 2.1.0
     *
     * @return array
     */
    function wc_get_scheduled_actions($args = array(), $return_format = \OBJECT)
    {
    }
    /**
     * General API functions for scheduling actions
     *
     * @package ActionScheduler.
     */
    /**
     * Enqueue an action to run one time, as soon as possible
     *
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     * @param bool   $unique Whether the action should be unique. It will not be scheduled if another pending or running action has the same hook and group parameters.
     * @param int    $priority Lower values take precedence over higher values. Defaults to 10, with acceptable values falling in the range 0-255.
     *
     * @return int The action ID. Zero if there was an error scheduling the action.
     */
    function as_enqueue_async_action($hook, $args = array(), $group = '', $unique = \false, $priority = 10)
    {
    }
    /**
     * Schedule an action to run one time
     *
     * @param int    $timestamp When the job will run.
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     * @param bool   $unique Whether the action should be unique. It will not be scheduled if another pending or running action has the same hook and group parameters.
     * @param int    $priority Lower values take precedence over higher values. Defaults to 10, with acceptable values falling in the range 0-255.
     *
     * @return int The action ID. Zero if there was an error scheduling the action.
     */
    function as_schedule_single_action($timestamp, $hook, $args = array(), $group = '', $unique = \false, $priority = 10)
    {
    }
    /**
     * Schedule a recurring action
     *
     * @param int    $timestamp When the first instance of the job will run.
     * @param int    $interval_in_seconds How long to wait between runs.
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     * @param bool   $unique Whether the action should be unique. It will not be scheduled if another pending or running action has the same hook and group parameters.
     * @param int    $priority Lower values take precedence over higher values. Defaults to 10, with acceptable values falling in the range 0-255.
     *
     * @return int The action ID. Zero if there was an error scheduling the action.
     */
    function as_schedule_recurring_action($timestamp, $interval_in_seconds, $hook, $args = array(), $group = '', $unique = \false, $priority = 10)
    {
    }
    /**
     * Schedule an action that recurs on a cron-like schedule.
     *
     * @param int    $timestamp The first instance of the action will be scheduled
     *           to run at a time calculated after this timestamp matching the cron
     *           expression. This can be used to delay the first instance of the action.
     * @param string $schedule A cron-link schedule string.
     * @see http://en.wikipedia.org/wiki/Cron
     *   *    *    *    *    *    *
     *   ┬    ┬    ┬    ┬    ┬    ┬
     *   |    |    |    |    |    |
     *   |    |    |    |    |    + year [optional]
     *   |    |    |    |    +----- day of week (0 - 7) (Sunday=0 or 7)
     *   |    |    |    +---------- month (1 - 12)
     *   |    |    +--------------- day of month (1 - 31)
     *   |    +-------------------- hour (0 - 23)
     *   +------------------------- min (0 - 59)
     * @param string $hook The hook to trigger.
     * @param array  $args Arguments to pass when the hook triggers.
     * @param string $group The group to assign this job to.
     * @param bool   $unique Whether the action should be unique. It will not be scheduled if another pending or running action has the same hook and group parameters.
     * @param int    $priority Lower values take precedence over higher values. Defaults to 10, with acceptable values falling in the range 0-255.
     *
     * @return int The action ID. Zero if there was an error scheduling the action.
     */
    function as_schedule_cron_action($timestamp, $schedule, $hook, $args = array(), $group = '', $unique = \false, $priority = 10)
    {
    }
    /**
     * Cancel the next occurrence of a scheduled action.
     *
     * While only the next instance of a recurring or cron action is unscheduled by this method, that will also prevent
     * all future instances of that recurring or cron action from being run. Recurring and cron actions are scheduled in
     * a sequence instead of all being scheduled at once. Each successive occurrence of a recurring action is scheduled
     * only after the former action is run. If the next instance is never run, because it's unscheduled by this function,
     * then the following instance will never be scheduled (or exist), which is effectively the same as being unscheduled
     * by this method also.
     *
     * @param string $hook The hook that the job will trigger.
     * @param array  $args Args that would have been passed to the job.
     * @param string $group The group the job is assigned to.
     *
     * @return int|null The scheduled action ID if a scheduled action was found, or null if no matching action found.
     */
    function as_unschedule_action($hook, $args = array(), $group = '')
    {
    }
    /**
     * Cancel all occurrences of a scheduled action.
     *
     * @param string $hook The hook that the job will trigger.
     * @param array  $args Args that would have been passed to the job.
     * @param string $group The group the job is assigned to.
     */
    function as_unschedule_all_actions($hook, $args = array(), $group = '')
    {
    }
    /**
     * Check if there is an existing action in the queue with a given hook, args and group combination.
     *
     * An action in the queue could be pending, in-progress or async. If the is pending for a time in
     * future, its scheduled date will be returned as a timestamp. If it is currently being run, or an
     * async action sitting in the queue waiting to be processed, in which case boolean true will be
     * returned. Or there may be no async, in-progress or pending action for this hook, in which case,
     * boolean false will be the return value.
     *
     * @param string $hook Name of the hook to search for.
     * @param array  $args Arguments of the action to be searched.
     * @param string $group Group of the action to be searched.
     *
     * @return int|bool The timestamp for the next occurrence of a pending scheduled action, true for an async or in-progress action or false if there is no matching action.
     */
    function as_next_scheduled_action($hook, $args = \null, $group = '')
    {
    }
    /**
     * Check if there is a scheduled action in the queue but more efficiently than as_next_scheduled_action().
     *
     * It's recommended to use this function when you need to know whether a specific action is currently scheduled
     * (pending or in-progress).
     *
     * @since 3.3.0
     *
     * @param string $hook  The hook of the action.
     * @param array  $args  Args that have been passed to the action. Null will matches any args.
     * @param string $group The group the job is assigned to.
     *
     * @return bool True if a matching action is pending or in-progress, false otherwise.
     */
    function as_has_scheduled_action($hook, $args = \null, $group = '')
    {
    }
    /**
     * Find scheduled actions
     *
     * @param array  $args Possible arguments, with their default values.
     *         'hook' => '' - the name of the action that will be triggered.
     *         'args' => NULL - the args array that will be passed with the action.
     *         'date' => NULL - the scheduled date of the action. Expects a DateTime object, a unix timestamp, or a string that can parsed with strtotime(). Used in UTC timezone.
     *         'date_compare' => '<=' - operator for testing "date". accepted values are '!=', '>', '>=', '<', '<=', '='.
     *         'modified' => NULL - the date the action was last updated. Expects a DateTime object, a unix timestamp, or a string that can parsed with strtotime(). Used in UTC timezone.
     *         'modified_compare' => '<=' - operator for testing "modified". accepted values are '!=', '>', '>=', '<', '<=', '='.
     *         'group' => '' - the group the action belongs to.
     *         'status' => '' - ActionScheduler_Store::STATUS_COMPLETE or ActionScheduler_Store::STATUS_PENDING.
     *         'claimed' => NULL - TRUE to find claimed actions, FALSE to find unclaimed actions, a string to find a specific claim ID.
     *         'per_page' => 5 - Number of results to return.
     *         'offset' => 0.
     *         'orderby' => 'date' - accepted values are 'hook', 'group', 'modified', 'date' or 'none'.
     *         'order' => 'ASC'.
     *
     * @param string $return_format OBJECT, ARRAY_A, or ids.
     *
     * @return array
     */
    function as_get_scheduled_actions($args = array(), $return_format = \OBJECT)
    {
    }
    /**
     * Helper function to create an instance of DateTime based on a given
     * string and timezone. By default, will return the current date/time
     * in the UTC timezone.
     *
     * Needed because new DateTime() called without an explicit timezone
     * will create a date/time in PHP's timezone, but we need to have
     * assurance that a date/time uses the right timezone (which we almost
     * always want to be UTC), which means we need to always include the
     * timezone when instantiating datetimes rather than leaving it up to
     * the PHP default.
     *
     * @param mixed  $date_string A date/time string. Valid formats are explained in http://php.net/manual/en/datetime.formats.php.
     * @param string $timezone A timezone identifier, like UTC or Europe/Lisbon. The list of valid identifiers is available http://php.net/manual/en/timezones.php.
     *
     * @return ActionScheduler_DateTime
     */
    function as_get_datetime_object($date_string = \null, $timezone = 'UTC')
    {
    }
    /**
     * Check if a specific feature is supported by the current version of Action Scheduler.
     *
     * @since 3.9.3
     *
     * @param string $feature The feature to check support for.
     *
     * @return bool True if the feature is supported, false otherwise.
     */
    function as_supports(string $feature): bool
    {
    }
}