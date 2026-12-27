<?php

namespace App\Support;

use RuntimeException;

/**
 * Tindakan yang tidak dibenarkan oleh keadaan tempahan. Mesejnya ialah kunci dalam admin.orders.errors.
 */
class SalesError extends RuntimeException {}
