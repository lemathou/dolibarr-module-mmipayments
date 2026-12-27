<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'MMI_PAYMENTS_PROPAL_ONLINE'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>1),
	'MMI_PAYMENTS_AMOUNT_ONLY'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>1),
	'MMIPAYMENTS_INVOICE_PAYMENT_ASSIGN'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_INVOICE_PAYMENT_CHANGE_AMOUNT'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_CAISSE_USER'=>array('type'=>'user', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_CAISSE_COMPANY'=>array('type'=>'company', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_DEFAULT_MODE'=>array('type'=>'types_paiements', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_DEFAULT_ACCOUNT'=>array('type'=>'comptes', 'enabled'=>1),
	'PDF_SHOW_LINK_TO_ONLINE_PAYMENT_ALWAYS'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	//'MMIPAYMENTS_FORM_CONFIRM_NOTIF'=>array('type'=>'yesno', 'enabled'=>1),
	'MMIPAYMENTS_PAGE'=>array('type'=>'separator', 'enabled'=>1),
	'MMIPAYMENTS_CGV_VOILE'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_CGV_URL'=>array('type'=>'string', 'enabled'=>1),
	'MMIPAYMENTS_NOTIFICATION_EMAIL'=>array('type'=>'string', 'enabled'=>1),
	'MMIPAYMENTS_WEBSITE_CONTACT_URL'=>array('type'=>'string', 'enabled'=>1),
	'MMIPAYMENTS_TRANSFER_ENABLED'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPAYMENTS_CHEQUE_ENABLED'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
