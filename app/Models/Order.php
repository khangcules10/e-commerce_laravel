<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   use HasFactory;

   protected $appends = ['totalPrice'];

   protected $fillable = ['username', 'email', 'phone', 'address', 'user_id', 'status', 'token', 'order_code'];

   public function user() {
      return $this->hasOne(User::class, 'id', 'user_id');
   }

   public function details() {
      return $this->hasMany(order_details::class, 'order_id', 'id');
   }

   public function getTotalPriceAttribute() {
      $t = 0;

      foreach($this->details as $item) {
         $t += $item->price * $item->quantity;
      }

      return $t;
   }

}
