<?php

/**
 * A helper file for Dcat Admin, to provide autocomplete information to your IDE
 *
 * This file should not be included in your code, only analyzed by your IDE!
 *
 * @author jqh <841324345@qq.com>
 */
namespace Dcat\Admin {
    use Illuminate\Support\Collection;

    /**
     * @property Grid\Column|Collection id
     * @property Grid\Column|Collection name
     * @property Grid\Column|Collection type
     * @property Grid\Column|Collection version
     * @property Grid\Column|Collection detail
     * @property Grid\Column|Collection created_at
     * @property Grid\Column|Collection updated_at
     * @property Grid\Column|Collection is_enabled
     * @property Grid\Column|Collection parent_id
     * @property Grid\Column|Collection order
     * @property Grid\Column|Collection icon
     * @property Grid\Column|Collection uri
     * @property Grid\Column|Collection extension
     * @property Grid\Column|Collection user_id
     * @property Grid\Column|Collection path
     * @property Grid\Column|Collection method
     * @property Grid\Column|Collection ip
     * @property Grid\Column|Collection input
     * @property Grid\Column|Collection permission_id
     * @property Grid\Column|Collection menu_id
     * @property Grid\Column|Collection slug
     * @property Grid\Column|Collection http_method
     * @property Grid\Column|Collection http_path
     * @property Grid\Column|Collection role_id
     * @property Grid\Column|Collection value
     * @property Grid\Column|Collection test
     * @property Grid\Column|Collection username
     * @property Grid\Column|Collection password
     * @property Grid\Column|Collection avatar
     * @property Grid\Column|Collection remember_token
     * @property Grid\Column|Collection tg_id
     * @property Grid\Column|Collection amount
     * @property Grid\Column|Collection content
     * @property Grid\Column|Collection period
     * @property Grid\Column|Collection prize
     * @property Grid\Column|Collection isreturn
     * @property Grid\Column|Collection amountreturn
     * @property Grid\Column|Collection first_name
     * @property Grid\Column|Collection invite_user
     * @property Grid\Column|Collection odds
     * @property Grid\Column|Collection bet_type
     * @property Grid\Column|Collection status
     * @property Grid\Column|Collection result_id
     * @property Grid\Column|Collection api_data
     * @property Grid\Column|Collection start_time
     * @property Grid\Column|Collection result
     * @property Grid\Column|Collection sum_num
     * @property Grid\Column|Collection end_time
     * @property Grid\Column|Collection draw_time
     * @property Grid\Column|Collection is_open
     * @property Grid\Column|Collection is_closed
     * @property Grid\Column|Collection is_settled
     * @property Grid\Column|Collection is_notify_30
     * @property Grid\Column|Collection format
     * @property Grid\Column|Collection example
     * @property Grid\Column|Collection keyboard_type
     * @property Grid\Column|Collection keyboard_name
     * @property Grid\Column|Collection inline_type
     * @property Grid\Column|Collection keyboard_value
     * @property Grid\Column|Collection seq_sn
     * @property Grid\Column|Collection scene
     * @property Grid\Column|Collection admin_id
     * @property Grid\Column|Collection line
     * @property Grid\Column|Collection en_keyboard_name
     * @property Grid\Column|Collection remark
     * @property Grid\Column|Collection en_value
     * @property Grid\Column|Collection uuid
     * @property Grid\Column|Collection connection
     * @property Grid\Column|Collection queue
     * @property Grid\Column|Collection payload
     * @property Grid\Column|Collection exception
     * @property Grid\Column|Collection failed_at
     * @property Grid\Column|Collection invite_link
     * @property Grid\Column|Collection group_id
     * @property Grid\Column|Collection invite_user_id
     * @property Grid\Column|Collection attempts
     * @property Grid\Column|Collection reserved_at
     * @property Grid\Column|Collection available_at
     * @property Grid\Column|Collection group_title
     * @property Grid\Column|Collection group_link
     * @property Grid\Column|Collection user_count
     * @property Grid\Column|Collection sq_sort
     * @property Grid\Column|Collection count
     * @property Grid\Column|Collection message_id
     * @property Grid\Column|Collection chat_id
     * @property Grid\Column|Collection delete_time
     * @property Grid\Column|Collection lucky_id
     * @property Grid\Column|Collection balance
     * @property Grid\Column|Collection max_amount
     * @property Grid\Column|Collection category
     * @property Grid\Column|Collection position
     * @property Grid\Column|Collection post_tag
     * @property Grid\Column|Collection podds
     * @property Grid\Column|Collection email
     * @property Grid\Column|Collection token
     * @property Grid\Column|Collection tokenable_type
     * @property Grid\Column|Collection tokenable_id
     * @property Grid\Column|Collection abilities
     * @property Grid\Column|Collection last_used_at
     * @property Grid\Column|Collection expires_at
     * @property Grid\Column|Collection url
     * @property Grid\Column|Collection account
     * @property Grid\Column|Collection deleted_at
     * @property Grid\Column|Collection trx_hash
     * @property Grid\Column|Collection tail
     * @property Grid\Column|Collection recharge_addr
     * @property Grid\Column|Collection transaction_id
     * @property Grid\Column|Collection coin
     * @property Grid\Column|Collection recharge_amount
     * @property Grid\Column|Collection order_no
     * @property Grid\Column|Collection bet_amount
     * @property Grid\Column|Collection return_amount
     * @property Grid\Column|Collection bot_token
     * @property Grid\Column|Collection bot_admin_username
     * @property Grid\Column|Collection bot_firstname
     * @property Grid\Column|Collection bot_username
     * @property Grid\Column|Collection comments
     * @property Grid\Column|Collection create_by
     * @property Grid\Column|Collection update_by
     * @property Grid\Column|Collection bot_id
     * @property Grid\Column|Collection group_type
     * @property Grid\Column|Collection tg_groupid
     * @property Grid\Column|Collection tg_groupusername
     * @property Grid\Column|Collection tg_groupnickname
     * @property Grid\Column|Collection first_time
     * @property Grid\Column|Collection last_time
     * @property Grid\Column|Collection stop_time
     * @property Grid\Column|Collection is_admin
     * @property Grid\Column|Collection cooperation
     * @property Grid\Column|Collection city
     * @property Grid\Column|Collection key_type
     * @property Grid\Column|Collection monitor_word
     * @property Grid\Column|Collection reply_photo
     * @property Grid\Column|Collection reply_content
     * @property Grid\Column|Collection opt_type
     * @property Grid\Column|Collection reply_markup
     * @property Grid\Column|Collection del_time
     * @property Grid\Column|Collection bind_addr
     * @property Grid\Column|Collection point
     * @property Grid\Column|Collection to_plat
     * @property Grid\Column|Collection email_verified_at
     * @property Grid\Column|Collection address
     * @property Grid\Column|Collection addr_type
     *
     * @method Grid\Column|Collection id(string $label = null)
     * @method Grid\Column|Collection name(string $label = null)
     * @method Grid\Column|Collection type(string $label = null)
     * @method Grid\Column|Collection version(string $label = null)
     * @method Grid\Column|Collection detail(string $label = null)
     * @method Grid\Column|Collection created_at(string $label = null)
     * @method Grid\Column|Collection updated_at(string $label = null)
     * @method Grid\Column|Collection is_enabled(string $label = null)
     * @method Grid\Column|Collection parent_id(string $label = null)
     * @method Grid\Column|Collection order(string $label = null)
     * @method Grid\Column|Collection icon(string $label = null)
     * @method Grid\Column|Collection uri(string $label = null)
     * @method Grid\Column|Collection extension(string $label = null)
     * @method Grid\Column|Collection user_id(string $label = null)
     * @method Grid\Column|Collection path(string $label = null)
     * @method Grid\Column|Collection method(string $label = null)
     * @method Grid\Column|Collection ip(string $label = null)
     * @method Grid\Column|Collection input(string $label = null)
     * @method Grid\Column|Collection permission_id(string $label = null)
     * @method Grid\Column|Collection menu_id(string $label = null)
     * @method Grid\Column|Collection slug(string $label = null)
     * @method Grid\Column|Collection http_method(string $label = null)
     * @method Grid\Column|Collection http_path(string $label = null)
     * @method Grid\Column|Collection role_id(string $label = null)
     * @method Grid\Column|Collection value(string $label = null)
     * @method Grid\Column|Collection test(string $label = null)
     * @method Grid\Column|Collection username(string $label = null)
     * @method Grid\Column|Collection password(string $label = null)
     * @method Grid\Column|Collection avatar(string $label = null)
     * @method Grid\Column|Collection remember_token(string $label = null)
     * @method Grid\Column|Collection tg_id(string $label = null)
     * @method Grid\Column|Collection amount(string $label = null)
     * @method Grid\Column|Collection content(string $label = null)
     * @method Grid\Column|Collection period(string $label = null)
     * @method Grid\Column|Collection prize(string $label = null)
     * @method Grid\Column|Collection isreturn(string $label = null)
     * @method Grid\Column|Collection amountreturn(string $label = null)
     * @method Grid\Column|Collection first_name(string $label = null)
     * @method Grid\Column|Collection invite_user(string $label = null)
     * @method Grid\Column|Collection odds(string $label = null)
     * @method Grid\Column|Collection bet_type(string $label = null)
     * @method Grid\Column|Collection status(string $label = null)
     * @method Grid\Column|Collection result_id(string $label = null)
     * @method Grid\Column|Collection api_data(string $label = null)
     * @method Grid\Column|Collection start_time(string $label = null)
     * @method Grid\Column|Collection result(string $label = null)
     * @method Grid\Column|Collection sum_num(string $label = null)
     * @method Grid\Column|Collection end_time(string $label = null)
     * @method Grid\Column|Collection draw_time(string $label = null)
     * @method Grid\Column|Collection is_open(string $label = null)
     * @method Grid\Column|Collection is_closed(string $label = null)
     * @method Grid\Column|Collection is_settled(string $label = null)
     * @method Grid\Column|Collection is_notify_30(string $label = null)
     * @method Grid\Column|Collection format(string $label = null)
     * @method Grid\Column|Collection example(string $label = null)
     * @method Grid\Column|Collection keyboard_type(string $label = null)
     * @method Grid\Column|Collection keyboard_name(string $label = null)
     * @method Grid\Column|Collection inline_type(string $label = null)
     * @method Grid\Column|Collection keyboard_value(string $label = null)
     * @method Grid\Column|Collection seq_sn(string $label = null)
     * @method Grid\Column|Collection scene(string $label = null)
     * @method Grid\Column|Collection admin_id(string $label = null)
     * @method Grid\Column|Collection line(string $label = null)
     * @method Grid\Column|Collection en_keyboard_name(string $label = null)
     * @method Grid\Column|Collection remark(string $label = null)
     * @method Grid\Column|Collection en_value(string $label = null)
     * @method Grid\Column|Collection uuid(string $label = null)
     * @method Grid\Column|Collection connection(string $label = null)
     * @method Grid\Column|Collection queue(string $label = null)
     * @method Grid\Column|Collection payload(string $label = null)
     * @method Grid\Column|Collection exception(string $label = null)
     * @method Grid\Column|Collection failed_at(string $label = null)
     * @method Grid\Column|Collection invite_link(string $label = null)
     * @method Grid\Column|Collection group_id(string $label = null)
     * @method Grid\Column|Collection invite_user_id(string $label = null)
     * @method Grid\Column|Collection attempts(string $label = null)
     * @method Grid\Column|Collection reserved_at(string $label = null)
     * @method Grid\Column|Collection available_at(string $label = null)
     * @method Grid\Column|Collection group_title(string $label = null)
     * @method Grid\Column|Collection group_link(string $label = null)
     * @method Grid\Column|Collection user_count(string $label = null)
     * @method Grid\Column|Collection sq_sort(string $label = null)
     * @method Grid\Column|Collection count(string $label = null)
     * @method Grid\Column|Collection message_id(string $label = null)
     * @method Grid\Column|Collection chat_id(string $label = null)
     * @method Grid\Column|Collection delete_time(string $label = null)
     * @method Grid\Column|Collection lucky_id(string $label = null)
     * @method Grid\Column|Collection balance(string $label = null)
     * @method Grid\Column|Collection max_amount(string $label = null)
     * @method Grid\Column|Collection category(string $label = null)
     * @method Grid\Column|Collection position(string $label = null)
     * @method Grid\Column|Collection post_tag(string $label = null)
     * @method Grid\Column|Collection podds(string $label = null)
     * @method Grid\Column|Collection email(string $label = null)
     * @method Grid\Column|Collection token(string $label = null)
     * @method Grid\Column|Collection tokenable_type(string $label = null)
     * @method Grid\Column|Collection tokenable_id(string $label = null)
     * @method Grid\Column|Collection abilities(string $label = null)
     * @method Grid\Column|Collection last_used_at(string $label = null)
     * @method Grid\Column|Collection expires_at(string $label = null)
     * @method Grid\Column|Collection url(string $label = null)
     * @method Grid\Column|Collection account(string $label = null)
     * @method Grid\Column|Collection deleted_at(string $label = null)
     * @method Grid\Column|Collection trx_hash(string $label = null)
     * @method Grid\Column|Collection tail(string $label = null)
     * @method Grid\Column|Collection recharge_addr(string $label = null)
     * @method Grid\Column|Collection transaction_id(string $label = null)
     * @method Grid\Column|Collection coin(string $label = null)
     * @method Grid\Column|Collection recharge_amount(string $label = null)
     * @method Grid\Column|Collection order_no(string $label = null)
     * @method Grid\Column|Collection bet_amount(string $label = null)
     * @method Grid\Column|Collection return_amount(string $label = null)
     * @method Grid\Column|Collection bot_token(string $label = null)
     * @method Grid\Column|Collection bot_admin_username(string $label = null)
     * @method Grid\Column|Collection bot_firstname(string $label = null)
     * @method Grid\Column|Collection bot_username(string $label = null)
     * @method Grid\Column|Collection comments(string $label = null)
     * @method Grid\Column|Collection create_by(string $label = null)
     * @method Grid\Column|Collection update_by(string $label = null)
     * @method Grid\Column|Collection bot_id(string $label = null)
     * @method Grid\Column|Collection group_type(string $label = null)
     * @method Grid\Column|Collection tg_groupid(string $label = null)
     * @method Grid\Column|Collection tg_groupusername(string $label = null)
     * @method Grid\Column|Collection tg_groupnickname(string $label = null)
     * @method Grid\Column|Collection first_time(string $label = null)
     * @method Grid\Column|Collection last_time(string $label = null)
     * @method Grid\Column|Collection stop_time(string $label = null)
     * @method Grid\Column|Collection is_admin(string $label = null)
     * @method Grid\Column|Collection cooperation(string $label = null)
     * @method Grid\Column|Collection city(string $label = null)
     * @method Grid\Column|Collection key_type(string $label = null)
     * @method Grid\Column|Collection monitor_word(string $label = null)
     * @method Grid\Column|Collection reply_photo(string $label = null)
     * @method Grid\Column|Collection reply_content(string $label = null)
     * @method Grid\Column|Collection opt_type(string $label = null)
     * @method Grid\Column|Collection reply_markup(string $label = null)
     * @method Grid\Column|Collection del_time(string $label = null)
     * @method Grid\Column|Collection bind_addr(string $label = null)
     * @method Grid\Column|Collection point(string $label = null)
     * @method Grid\Column|Collection to_plat(string $label = null)
     * @method Grid\Column|Collection email_verified_at(string $label = null)
     * @method Grid\Column|Collection address(string $label = null)
     * @method Grid\Column|Collection addr_type(string $label = null)
     */
    class Grid {}

    class MiniGrid extends Grid {}

    /**
     * @property Show\Field|Collection id
     * @property Show\Field|Collection name
     * @property Show\Field|Collection type
     * @property Show\Field|Collection version
     * @property Show\Field|Collection detail
     * @property Show\Field|Collection created_at
     * @property Show\Field|Collection updated_at
     * @property Show\Field|Collection is_enabled
     * @property Show\Field|Collection parent_id
     * @property Show\Field|Collection order
     * @property Show\Field|Collection icon
     * @property Show\Field|Collection uri
     * @property Show\Field|Collection extension
     * @property Show\Field|Collection user_id
     * @property Show\Field|Collection path
     * @property Show\Field|Collection method
     * @property Show\Field|Collection ip
     * @property Show\Field|Collection input
     * @property Show\Field|Collection permission_id
     * @property Show\Field|Collection menu_id
     * @property Show\Field|Collection slug
     * @property Show\Field|Collection http_method
     * @property Show\Field|Collection http_path
     * @property Show\Field|Collection role_id
     * @property Show\Field|Collection value
     * @property Show\Field|Collection test
     * @property Show\Field|Collection username
     * @property Show\Field|Collection password
     * @property Show\Field|Collection avatar
     * @property Show\Field|Collection remember_token
     * @property Show\Field|Collection tg_id
     * @property Show\Field|Collection amount
     * @property Show\Field|Collection content
     * @property Show\Field|Collection period
     * @property Show\Field|Collection prize
     * @property Show\Field|Collection isreturn
     * @property Show\Field|Collection amountreturn
     * @property Show\Field|Collection first_name
     * @property Show\Field|Collection invite_user
     * @property Show\Field|Collection odds
     * @property Show\Field|Collection bet_type
     * @property Show\Field|Collection status
     * @property Show\Field|Collection result_id
     * @property Show\Field|Collection api_data
     * @property Show\Field|Collection start_time
     * @property Show\Field|Collection result
     * @property Show\Field|Collection sum_num
     * @property Show\Field|Collection end_time
     * @property Show\Field|Collection draw_time
     * @property Show\Field|Collection is_open
     * @property Show\Field|Collection is_closed
     * @property Show\Field|Collection is_settled
     * @property Show\Field|Collection is_notify_30
     * @property Show\Field|Collection format
     * @property Show\Field|Collection example
     * @property Show\Field|Collection keyboard_type
     * @property Show\Field|Collection keyboard_name
     * @property Show\Field|Collection inline_type
     * @property Show\Field|Collection keyboard_value
     * @property Show\Field|Collection seq_sn
     * @property Show\Field|Collection scene
     * @property Show\Field|Collection admin_id
     * @property Show\Field|Collection line
     * @property Show\Field|Collection en_keyboard_name
     * @property Show\Field|Collection remark
     * @property Show\Field|Collection en_value
     * @property Show\Field|Collection uuid
     * @property Show\Field|Collection connection
     * @property Show\Field|Collection queue
     * @property Show\Field|Collection payload
     * @property Show\Field|Collection exception
     * @property Show\Field|Collection failed_at
     * @property Show\Field|Collection invite_link
     * @property Show\Field|Collection group_id
     * @property Show\Field|Collection invite_user_id
     * @property Show\Field|Collection attempts
     * @property Show\Field|Collection reserved_at
     * @property Show\Field|Collection available_at
     * @property Show\Field|Collection group_title
     * @property Show\Field|Collection group_link
     * @property Show\Field|Collection user_count
     * @property Show\Field|Collection sq_sort
     * @property Show\Field|Collection count
     * @property Show\Field|Collection message_id
     * @property Show\Field|Collection chat_id
     * @property Show\Field|Collection delete_time
     * @property Show\Field|Collection lucky_id
     * @property Show\Field|Collection balance
     * @property Show\Field|Collection max_amount
     * @property Show\Field|Collection category
     * @property Show\Field|Collection position
     * @property Show\Field|Collection post_tag
     * @property Show\Field|Collection podds
     * @property Show\Field|Collection email
     * @property Show\Field|Collection token
     * @property Show\Field|Collection tokenable_type
     * @property Show\Field|Collection tokenable_id
     * @property Show\Field|Collection abilities
     * @property Show\Field|Collection last_used_at
     * @property Show\Field|Collection expires_at
     * @property Show\Field|Collection url
     * @property Show\Field|Collection account
     * @property Show\Field|Collection deleted_at
     * @property Show\Field|Collection trx_hash
     * @property Show\Field|Collection tail
     * @property Show\Field|Collection recharge_addr
     * @property Show\Field|Collection transaction_id
     * @property Show\Field|Collection coin
     * @property Show\Field|Collection recharge_amount
     * @property Show\Field|Collection order_no
     * @property Show\Field|Collection bet_amount
     * @property Show\Field|Collection return_amount
     * @property Show\Field|Collection bot_token
     * @property Show\Field|Collection bot_admin_username
     * @property Show\Field|Collection bot_firstname
     * @property Show\Field|Collection bot_username
     * @property Show\Field|Collection comments
     * @property Show\Field|Collection create_by
     * @property Show\Field|Collection update_by
     * @property Show\Field|Collection bot_id
     * @property Show\Field|Collection group_type
     * @property Show\Field|Collection tg_groupid
     * @property Show\Field|Collection tg_groupusername
     * @property Show\Field|Collection tg_groupnickname
     * @property Show\Field|Collection first_time
     * @property Show\Field|Collection last_time
     * @property Show\Field|Collection stop_time
     * @property Show\Field|Collection is_admin
     * @property Show\Field|Collection cooperation
     * @property Show\Field|Collection city
     * @property Show\Field|Collection key_type
     * @property Show\Field|Collection monitor_word
     * @property Show\Field|Collection reply_photo
     * @property Show\Field|Collection reply_content
     * @property Show\Field|Collection opt_type
     * @property Show\Field|Collection reply_markup
     * @property Show\Field|Collection del_time
     * @property Show\Field|Collection bind_addr
     * @property Show\Field|Collection point
     * @property Show\Field|Collection to_plat
     * @property Show\Field|Collection email_verified_at
     * @property Show\Field|Collection address
     * @property Show\Field|Collection addr_type
     *
     * @method Show\Field|Collection id(string $label = null)
     * @method Show\Field|Collection name(string $label = null)
     * @method Show\Field|Collection type(string $label = null)
     * @method Show\Field|Collection version(string $label = null)
     * @method Show\Field|Collection detail(string $label = null)
     * @method Show\Field|Collection created_at(string $label = null)
     * @method Show\Field|Collection updated_at(string $label = null)
     * @method Show\Field|Collection is_enabled(string $label = null)
     * @method Show\Field|Collection parent_id(string $label = null)
     * @method Show\Field|Collection order(string $label = null)
     * @method Show\Field|Collection icon(string $label = null)
     * @method Show\Field|Collection uri(string $label = null)
     * @method Show\Field|Collection extension(string $label = null)
     * @method Show\Field|Collection user_id(string $label = null)
     * @method Show\Field|Collection path(string $label = null)
     * @method Show\Field|Collection method(string $label = null)
     * @method Show\Field|Collection ip(string $label = null)
     * @method Show\Field|Collection input(string $label = null)
     * @method Show\Field|Collection permission_id(string $label = null)
     * @method Show\Field|Collection menu_id(string $label = null)
     * @method Show\Field|Collection slug(string $label = null)
     * @method Show\Field|Collection http_method(string $label = null)
     * @method Show\Field|Collection http_path(string $label = null)
     * @method Show\Field|Collection role_id(string $label = null)
     * @method Show\Field|Collection value(string $label = null)
     * @method Show\Field|Collection test(string $label = null)
     * @method Show\Field|Collection username(string $label = null)
     * @method Show\Field|Collection password(string $label = null)
     * @method Show\Field|Collection avatar(string $label = null)
     * @method Show\Field|Collection remember_token(string $label = null)
     * @method Show\Field|Collection tg_id(string $label = null)
     * @method Show\Field|Collection amount(string $label = null)
     * @method Show\Field|Collection content(string $label = null)
     * @method Show\Field|Collection period(string $label = null)
     * @method Show\Field|Collection prize(string $label = null)
     * @method Show\Field|Collection isreturn(string $label = null)
     * @method Show\Field|Collection amountreturn(string $label = null)
     * @method Show\Field|Collection first_name(string $label = null)
     * @method Show\Field|Collection invite_user(string $label = null)
     * @method Show\Field|Collection odds(string $label = null)
     * @method Show\Field|Collection bet_type(string $label = null)
     * @method Show\Field|Collection status(string $label = null)
     * @method Show\Field|Collection result_id(string $label = null)
     * @method Show\Field|Collection api_data(string $label = null)
     * @method Show\Field|Collection start_time(string $label = null)
     * @method Show\Field|Collection result(string $label = null)
     * @method Show\Field|Collection sum_num(string $label = null)
     * @method Show\Field|Collection end_time(string $label = null)
     * @method Show\Field|Collection draw_time(string $label = null)
     * @method Show\Field|Collection is_open(string $label = null)
     * @method Show\Field|Collection is_closed(string $label = null)
     * @method Show\Field|Collection is_settled(string $label = null)
     * @method Show\Field|Collection is_notify_30(string $label = null)
     * @method Show\Field|Collection format(string $label = null)
     * @method Show\Field|Collection example(string $label = null)
     * @method Show\Field|Collection keyboard_type(string $label = null)
     * @method Show\Field|Collection keyboard_name(string $label = null)
     * @method Show\Field|Collection inline_type(string $label = null)
     * @method Show\Field|Collection keyboard_value(string $label = null)
     * @method Show\Field|Collection seq_sn(string $label = null)
     * @method Show\Field|Collection scene(string $label = null)
     * @method Show\Field|Collection admin_id(string $label = null)
     * @method Show\Field|Collection line(string $label = null)
     * @method Show\Field|Collection en_keyboard_name(string $label = null)
     * @method Show\Field|Collection remark(string $label = null)
     * @method Show\Field|Collection en_value(string $label = null)
     * @method Show\Field|Collection uuid(string $label = null)
     * @method Show\Field|Collection connection(string $label = null)
     * @method Show\Field|Collection queue(string $label = null)
     * @method Show\Field|Collection payload(string $label = null)
     * @method Show\Field|Collection exception(string $label = null)
     * @method Show\Field|Collection failed_at(string $label = null)
     * @method Show\Field|Collection invite_link(string $label = null)
     * @method Show\Field|Collection group_id(string $label = null)
     * @method Show\Field|Collection invite_user_id(string $label = null)
     * @method Show\Field|Collection attempts(string $label = null)
     * @method Show\Field|Collection reserved_at(string $label = null)
     * @method Show\Field|Collection available_at(string $label = null)
     * @method Show\Field|Collection group_title(string $label = null)
     * @method Show\Field|Collection group_link(string $label = null)
     * @method Show\Field|Collection user_count(string $label = null)
     * @method Show\Field|Collection sq_sort(string $label = null)
     * @method Show\Field|Collection count(string $label = null)
     * @method Show\Field|Collection message_id(string $label = null)
     * @method Show\Field|Collection chat_id(string $label = null)
     * @method Show\Field|Collection delete_time(string $label = null)
     * @method Show\Field|Collection lucky_id(string $label = null)
     * @method Show\Field|Collection balance(string $label = null)
     * @method Show\Field|Collection max_amount(string $label = null)
     * @method Show\Field|Collection category(string $label = null)
     * @method Show\Field|Collection position(string $label = null)
     * @method Show\Field|Collection post_tag(string $label = null)
     * @method Show\Field|Collection podds(string $label = null)
     * @method Show\Field|Collection email(string $label = null)
     * @method Show\Field|Collection token(string $label = null)
     * @method Show\Field|Collection tokenable_type(string $label = null)
     * @method Show\Field|Collection tokenable_id(string $label = null)
     * @method Show\Field|Collection abilities(string $label = null)
     * @method Show\Field|Collection last_used_at(string $label = null)
     * @method Show\Field|Collection expires_at(string $label = null)
     * @method Show\Field|Collection url(string $label = null)
     * @method Show\Field|Collection account(string $label = null)
     * @method Show\Field|Collection deleted_at(string $label = null)
     * @method Show\Field|Collection trx_hash(string $label = null)
     * @method Show\Field|Collection tail(string $label = null)
     * @method Show\Field|Collection recharge_addr(string $label = null)
     * @method Show\Field|Collection transaction_id(string $label = null)
     * @method Show\Field|Collection coin(string $label = null)
     * @method Show\Field|Collection recharge_amount(string $label = null)
     * @method Show\Field|Collection order_no(string $label = null)
     * @method Show\Field|Collection bet_amount(string $label = null)
     * @method Show\Field|Collection return_amount(string $label = null)
     * @method Show\Field|Collection bot_token(string $label = null)
     * @method Show\Field|Collection bot_admin_username(string $label = null)
     * @method Show\Field|Collection bot_firstname(string $label = null)
     * @method Show\Field|Collection bot_username(string $label = null)
     * @method Show\Field|Collection comments(string $label = null)
     * @method Show\Field|Collection create_by(string $label = null)
     * @method Show\Field|Collection update_by(string $label = null)
     * @method Show\Field|Collection bot_id(string $label = null)
     * @method Show\Field|Collection group_type(string $label = null)
     * @method Show\Field|Collection tg_groupid(string $label = null)
     * @method Show\Field|Collection tg_groupusername(string $label = null)
     * @method Show\Field|Collection tg_groupnickname(string $label = null)
     * @method Show\Field|Collection first_time(string $label = null)
     * @method Show\Field|Collection last_time(string $label = null)
     * @method Show\Field|Collection stop_time(string $label = null)
     * @method Show\Field|Collection is_admin(string $label = null)
     * @method Show\Field|Collection cooperation(string $label = null)
     * @method Show\Field|Collection city(string $label = null)
     * @method Show\Field|Collection key_type(string $label = null)
     * @method Show\Field|Collection monitor_word(string $label = null)
     * @method Show\Field|Collection reply_photo(string $label = null)
     * @method Show\Field|Collection reply_content(string $label = null)
     * @method Show\Field|Collection opt_type(string $label = null)
     * @method Show\Field|Collection reply_markup(string $label = null)
     * @method Show\Field|Collection del_time(string $label = null)
     * @method Show\Field|Collection bind_addr(string $label = null)
     * @method Show\Field|Collection point(string $label = null)
     * @method Show\Field|Collection to_plat(string $label = null)
     * @method Show\Field|Collection email_verified_at(string $label = null)
     * @method Show\Field|Collection address(string $label = null)
     * @method Show\Field|Collection addr_type(string $label = null)
     */
    class Show {}

    /**
     
     */
    class Form {}

}

namespace Dcat\Admin\Grid {
    /**
     * @method $this video(...$params)
     * @method $this audio(...$params)
     * @method $this code(...$params)
     */
    class Column {}

    /**
     
     */
    class Filter {}
}

namespace Dcat\Admin\Show {
    /**
     * @method $this video(...$params)
     * @method $this audio(...$params)
     */
    class Field {}
}
