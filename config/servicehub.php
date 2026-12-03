<?php
return [
 'roles'=>[
  'admin'=>['dashboard.admin','users.manage','profile.manage','customers.manage','categories.view','categories.manage','devices.view','devices.manage','services.view','services.manage','orders.view','orders.assign','orders.cancel','orders.tracking','inventory.view','inventory.manage','payments.view','payments.bill','payments.correct','reports.view'],
  'staff'=>['dashboard.staff','profile.manage','customers.manage','categories.view','devices.view','devices.manage','services.view','orders.view','orders.create','orders.receive','orders.assign','orders.decide','orders.cancel','orders.tracking','inventory.view','payments.view','payments.bill','payments.submit','payments.verify','orders.deliver'],
  'technician'=>['dashboard.technician','profile.manage','orders.view','orders.work','inventory.use'],
  'customer'=>['dashboard.customer','profile.manage','devices.view','devices.manage','orders.view','orders.create','orders.decide','orders.cancel','orders.tracking','payments.view','payments.submit'],
 ],
];
