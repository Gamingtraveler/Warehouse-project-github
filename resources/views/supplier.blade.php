//class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }
        publi function store(Request $request)
    {
        Supplier::create($request->all());
        return redirect('/suppliers');
    }
}
//