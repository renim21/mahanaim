use App\Models\Pengumuman;
use Illuminate\Http\Request;

class AdminPengumumanController extends Controller
{
    public function index()
    {
        return view('admin.pengumuman');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi'   => 'required'
        ]);

        Pengumuman::create($request->all());

        return back()->with('success','Pengumuman berhasil disimpan');
    }
}
