<?php
return [
    //用户相关
    'notregistered'=>'用户未注册，请先注册!命令：/register',
    'userbanned'=>'用户已禁用，请联系管理员处理',
    'novalidaction'=>'您没有权限操作',
    'change_lang_tips'=>'切换语言成功',
    'balance' => '余额',
    'recharge' => '充值',
    'contact_service' => '联系客服',
    'return'=>'🔙返回',
    'main_menu'=>'💒主菜单',
    'usage'=>'使用说明📜',
    'buy'=>'✅购买',
    'return2'=>'返回↩️',
    'close'=>'❌关闭',
    'userinfo'=> "您的ID:  :tg_id
您的用户名:  <a href=\"https://t.me/:username\">:username</a>
注册日期:  :register_time


您的余额:  :balance U
您的点券： :point",
    'nobalance'=>'余额不足',
    'insufficient_balance'=>'❌余额不足，请及时充值！',
    'select_amount'=>'💰请选择下面充值订单金额
💹请严格按照金额转账‼️',
    'user_id'=>'用户ID',
    //充值
    'no_recharge_addr'=>'管理员未设置充值地址，无法充值，请联系管理员',
    'no_withdraw_addr'=>'❗️❗️ 您未绑定TRC20地址，绑定后使用TRC20地址进行转账充值❗️❗️
请发送trc20地址:',
    'balance_err'=>'⚠️余额不足无法提现',
    'amount_err_input'=>'格式不对，请重新输入:',
    'balance_err_input'=>'⚠️余额不足，请重新输入:',
    'recharge_success'=>'💰充值到账提醒
➖➖➖➖➖➖
充值USDT：:amount U
当前账户余额：:balance U
➖➖➖➖➖➖',
    'recharge_input'=>'请输入充值金额:',
    'recharge_success_txt'=>'充值成功',
    'recharge_ing_txt'=>'进行中',
    'recharge_expired_txt'=>'已过期',
    'message_err'=>'消息发送异常',
    'cancel_recharge'=>'取消充值',
    'pri_bind_fail'=>'绑定TRC20地址失败',
    'pri_bind_success'=>'绑定TRC20地址成功 ❗️ (如果想要更改地址，直接窗口发送新的TRC20地址)',
    'pri_recharge_text'=>"🏦 USDT-TRC20 充值 - 代币存入
官方充值地址（点击地址复制）
<code>:recharge_addr</code>

订单金额：:amount U
充值订单号 :order_no

‼️请务必按照上面订单金额支付，否则无法自动到账
1️⃣支付时效:valid_time分钟，超时后请重新下单
2️⃣转账完成后1分钟内自动增加账户余额",
    'recharge_err'=>"❌ 订单支付超时(或金额错误)",
    'contact_trx'=>":username",
    "rechargemsg"=>'✅ 上分 <b>:amount</b> 成功
🔹您的用户: <code>:username</code>
🔹您的用户ID: <code>:tgId</code>
🔹余额: <b>:balance</b> ',
    "withdrawmsg"=>'✅ 下分 <b>:amount</b> 成功
🔹您的用户:  <code>:username</code>
🔹您的用户ID: <code>:tgId</code>
🔹余额: <b>:balance</b> ',

];
