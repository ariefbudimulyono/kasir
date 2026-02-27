
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPenjualan = Penjualan::count();
        $totalPendapatan = Penjualan::sum('total');
        $penjualanTerbaru = Penjualan::latest()->take(5)->get();

        return view('dashboard', compact('totalPenjualan', 'totalPendapatan', 'penjualanTerbaru'));
    }
}