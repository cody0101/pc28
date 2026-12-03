<?php
return [
    // User related
    'notregistered' => 'User not registered, please register first! Command: /register',
    'userbanned' => 'User banned, please contact the administrator for assistance',
    'novalidaction' => 'You do not have permission to perform this action',
    'change_lang_tips' => 'Switch language successful',
    'balance' => 'Balance',
    'return' => '🔙 Return',
    'main_menu' => '💒 Main Menu',
    'usage' => 'Usage Instructions 📜',
    'buy' => '✅ Buy',
    'return2' => 'Return ↩️',
    'close' => '❌ Close',
    'userinfo' => "Your ID: :tg_id
Your username: <a href=\"https://t.me/:username\">:username</a>
Registration date: :register_time

Total purchase quantity: :total_num

Total purchase amount: :total_amount USDT

Your balance: :balance USDT",
    'buy_info' => "✅ You are buying: :title

💰 Price: :price USDT

🏢 Stock: :count

❗️ If you have not used our products before, please make a small test purchase first to avoid unnecessary disputes! Thank you for your cooperation!",
    'nobalance' => 'Insufficient balance',
    'goods_list' => '🛒 Choose the items you need:
❗️ If you have not used our products before, please make a small test purchase first to avoid unnecessary disputes! Thank you for your cooperation',
    'empty_goods' => '🚫 No goods available, please contact customer service to add
🤵‍ Customer Service: :username',
    'contact_service' => "☎️ Customer Service: <a href=\"https://t.me/:username\">:username</a>
☎️ Our Channel <a href=\"https://t.me/:channel\">@:channel</a>

🌈 New customers must read:
🌈 If you have not used our products before, please make a small test purchase first to avoid unnecessary disputes! Thank you for your cooperation!!!",
    'buy_msg' => "Enter quantity:
Format: <code>Buy 10</code> Or <code>10</code>",
    'buy_text' => 'Buy',
    'insufficient_msg' => "❌ Insufficient stock, please choose a different quantity!
Current stock: :stock",
    'insufficient_msg2' => "❌ Insufficient stock",
    'insufficient_balance' => '❌ Insufficient balance, please recharge in time!',
    'select_amount' => '💰 Please select the recharge order amount below

💹 Please transfer the exact amount‼️',

    'buy_tips' => "Packaging in progress! Please wait a moment
❗️❗️ Second password (2fa) required, please contact management: :username",
    'buy_error' => "Purchase failed, please contact the administrator",
    'zip_error' => "Packaging failed, please contact the administrator",

    'user_id' => 'User ID',
    // Recharge
    'no_recharge_addr' => 'Admin has not set a recharge address, unable to recharge, please contact the administrator',
    'no_withdraw_addr' => '❗️❗️ You have not bound a TRC20 address, please bind a TRC20 address for transferring recharge❗️❗️
Please send TRC20 address:',
    'balance_err' => '⚠️ Insufficient balance, cannot withdraw',
    'amount_err_input' => 'Incorrect format, please re-enter:',
    'balance_err_input' => '⚠️ Insufficient balance, please re-enter:',
    'recharge_success' => 'Congratulations! @:username Recharge successful! Recharge amount: :amount',
    'recharge_input' => 'Enter recharge amount:',
    'recharge_success_txt' => 'Recharge successful',
    'recharge_ing_txt' => 'In progress',
    'recharge_expired_txt' => 'Expired',
    'message_err' => 'Message sending exception',
    'cancel_recharge' => 'Cancel recharge',
    // Buttons
    'pri_balance_btn' => '👓 User Center',
    'pri_goods_btn' => '🛒 Goods List',
    'pri_recharge_btn' => '💳 Recharge Balance',
    'pri_lang_btn' => '🌐 Switch Language',
    'pri_service_btn' => '📞 Contact Customer Service',

    'pri_bind_fail' => 'Failed to bind TRC20 address',
    'pri_bind_success' => 'Bound TRC20 address successfully ❗️ (If you want to change the address, simply send the new TRC20 address in this chat)',
    'pri_recharge_text' => "Recharge Details

Actual payment amount: :amount :coin

Receiving Address: <code>:recharge_addr</code>

❗️❗️❗️❗️ Please make sure to transfer the exact amount including decimals, we will not be responsible for any discrepancies due to incorrect amounts ❗️❗️❗️❗️

Creation Time: :created_time
End Time: :end_time

Please complete the payment within :valid_time minutes, otherwise the order will expire",
    'recharge_err' => "❌ Order payment timeout (or incorrect amount)",

    'contact_trx'=>":username",
];
