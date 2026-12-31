<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Product;
// use Wishlistable;
use App\Models\User;
use App\Services\Pesapal;
use Illuminate\Support\Str;
use App\Models\orders;
use Auth;
use App\Models\Payment;
use App\Models\ReplyMessage;
use AmrShawky\LaravelCurrency\Facade\Currency;
use Session;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;


class ShopController extends Controller
{
    private function storeCategories()
    {
        $icons = ['laptop'=>'laptop','desktop'=>'desktop','accessor'=>'headphones','monitor'=>'desktop','print'=>'print','network'=>'wifi','camera'=>'camera','storage'=>'hdd-o','bag'=>'briefcase','audio'=>'volume-up','watch'=>'clock-o','software'=>'code'];
        return DB::table('categories')->get(['id', 'title'])->sortBy(function ($cat) use ($icons) {
            $cat->icon = 'th-large';
            foreach (array_keys($icons) as $rank => $key) {
                if (str_contains(strtolower($cat->title), $key)) {
                    $cat->icon = $icons[$key];
                    return $rank;
                }
            }
            return 99;
        });
    }

    public function index()
    {
        Session::forget('tags');
        $url = url('/');
        SEOMeta::setTitle('Laptops Shop In Kenya | RoyalTech Computers Limited | Laptops in Kenya');
        SEOMeta::setDescription('Affordable Laptops, Desktop Computers, Audio and Video, Accessories, Bag Collection, Cameras and Accessories affordable computer accessories');
        SEOMeta::setCanonical(''.$url.'/e-commerce');

        OpenGraph::setDescription('Affordable Laptops, Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
        OpenGraph::setTitle('Laptops Shop In Kenya | RoyalTech Computers Limited | Laptops in Kenya');
        OpenGraph::setUrl(''.$url.'/e-commerce');
        OpenGraph::addProperty('type', 'articles');

        TwitterCard::setTitle('Laptops Shop In Kenya | RoyalTech Computers Limited | Laptops in Kenya');
        TwitterCard::setSite('@RoyaltechC');

        JsonLd::setTitle('Laptops Shop In Kenya | RoyalTech Computers Limited | Laptops in Kenya');
        JsonLd::setDescription('Affordable Laptops,Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
        JsonLd::addImage(''.$url.'/uploads/Royaltech-Original-1.png');
        $Products = DB::table('products')->orderBy('id','DESC')->get();
        $title = "All Products";
        $categories = $this->storeCategories();
        $services = DB::table('services')->get(['slung', 'title']);
        return view('shop.storefront', compact('Products', 'title', 'categories', 'services'));
    }

    public function product($slung)
    {
        Session::forget('tags');
        $url = url('/');
        $Products = DB::table('products')->where('slung',$slung)->get();
        foreach ($Products as $key => $value) {
            SEOMeta::setTitle(''.$value->name.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            SEOMeta::setDescription(''.$value->meta.' - Affordable Laptops, Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            SEOMeta::setCanonical(''.$url.'/e-commerce/product/'.$slung.'');

            OpenGraph::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            OpenGraph::setTitle(''.$value->name.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            OpenGraph::setUrl(''.$url.'/e-commerce/product/'.$slung.'');
            OpenGraph::addProperty('type', 'articles');

            TwitterCard::setTitle(''.$value->name.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            TwitterCard::setSite('@RoyaltechC');

            JsonLd::setTitle(''.$value->name.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            JsonLd::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            JsonLd::addImage(''.$url.'/uploads/Royaltech-Original-1.png');

            $categories = $this->storeCategories();
            $services = DB::table('services')->get(['slung', 'title']);
            return view('shop.product', compact('Products', 'categories', 'services'));
        }
    }

    public function brand($slung)
    {
        // Set Session
        Session::forget('tags');
        $url = url('/');
            SEOMeta::setTitle(''.$slung.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
            SEOMeta::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            SEOMeta::setCanonical(''.$url.'/e-commerce/product/brand/'.$slung.'');

            OpenGraph::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            OpenGraph::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            OpenGraph::setUrl(''.$url.'/e-commerce/product/brand/'.$slung.'');
            OpenGraph::addProperty('type', 'articles');

            TwitterCard::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            TwitterCard::setSite('@RoyaltechC');

            JsonLd::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
            JsonLd::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            JsonLd::addImage(''.$url.'/uploads/Royaltech-Original-1.png');
        $Products = DB::table('products')->where('brand',$slung)->get();
        $title = $slung;
        return view('shop.index', compact('Products','title'));
    }

    public function tags($slung)
    {
        $Category =DB::table('categories')->where('slung',$slung)->get();
        foreach($Category as $Cat){
        $url = url('/');
        SEOMeta::setTitle(''.$Cat->title.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
        SEOMeta::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
        SEOMeta::setCanonical(''.$url.'/e-commerce/product/tags/'.$slung.'');

        OpenGraph::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
        OpenGraph::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
        OpenGraph::setUrl(''.$url.'/e-commerce/product/tags/'.$slung.'');
        OpenGraph::addProperty('type', 'articles');

        TwitterCard::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
        TwitterCard::setSite('@RoyaltechC');

        JsonLd::setTitle(''.$slung.' | RoyalTech Computers Limited | Laptops Hire in Kenya');
        JsonLd::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
        JsonLd::addImage(''.$url.'/uploads/Royaltech-Original-1.png');

            $Products = DB::table('products')->where('category',$Cat->id)->get();
            $title = $Cat->title;
        }
        //set Sesion
        Session::put('tags',$slung);
        return view('shop.index', compact('Products','title'));
    }



    public function quick_view(Request $request, string $slung)
    {
        $item = DB::table('products')->where('slung', $slung)->first();
        abort_unless($item, 404);

        // A copied link or a browser without fetch metadata gets the full product.
        $embedded = $request->header('Sec-Fetch-Dest') === 'iframe'
            && $request->header('Sec-Fetch-Site') === 'same-origin';
        $response = $embedded
            ? response()->view('shop.quick', compact('item'))
            : redirect()->route('product', $item->slung);

        return $response->withHeaders([
            'Vary' => 'Sec-Fetch-Dest, Sec-Fetch-Site',
            'Cache-Control' => 'private, no-store',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function cart()
    {
        $cartItems = \Cart::getContent();
        $slugs = DB::table('products')->whereIn('id', $cartItems->keys())->pluck('slung', 'id');
        $totals = cart_totals();

        return view('shop.cart', compact('cartItems', 'slugs', 'totals'));
    }

    public function checkout()
    {
        $cartItems = \Cart::getContent();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.list');
        }
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $totals = cart_totals();
        Session::put('description', $cartItems->last()->name);
        Session::put('amount', $totals['total']);

        return view('shop.checkout', compact('cartItems', 'totals'));
    }

    public function add_to_cart(Request $request, $id)
    {
        $request->validate(['quantity' => 'sometimes|integer|min:1|max:1000']);
        $quantity = (int) $request->input('quantity', 1);
        $Product = Product::findOrFail($id);
        \Cart::add([
            'id' => $Product->id,
            'name' => $Product->name,
            'price' => $Product->price,
            'quantity' => $quantity,
            'attributes' => array(
            'image' => $Product->image_one,
            )
        ]);
        return response()->json([
            'id' => $Product->id,
            'name' => $Product->name,
            'slung' => $Product->slung,
            'price' => $Product->price,
            'quantity' => $quantity,
            'cartCount' => \Cart::getTotalQuantity(),
            'cartTotal' => \Cart::getTotal(),
            'image' => $Product->image_one,
        ]);

    }

    public function add_to_wishlist($id)
    {
        $Product = Product::find($id);
        \Cart::add([
            'id' => $Product->id,
            'name' => $Product->name,
            'price' => $Product->price,
            'quantity' => 1,
            'attributes' => array(
            'image' => $Product->image_one,
            )
        ]);
        $url = url('/');
        return response()->json([
            'id' => $Product->id,
            'name' => $Product->name,
            'slung' => $Product->slung,
            'price' => $Product->price,
            'quantity' => 1,
            'image' => $Product->image_one,
        ]);

    }



    public function removeCart($id)
    {
        \Cart::remove($id);

        return redirect()->route('cart.list')->with('success', 'Item removed from your cart.');
    }

    public function updateCartQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:1000',
            'step' => 'sometimes|in:-1,1',
        ]);
        abort_unless(\Cart::get($id), 404);
        $quantity = max(1, min(1000, $request->integer('quantity') + $request->integer('step')));
        \Cart::update($id, ['quantity' => ['relative' => false, 'value' => $quantity]]);

        if ($request->expectsJson()) {
            return response()->json(cart_totals() + [
                'quantity' => $quantity,
                'lineTotal' => \Cart::get($id)->price * $quantity,
            ]);
        }

        return redirect()->route('cart.list')->with('success', 'Cart updated.');
    }

    // A refresh only displays the existing payment. Creation belongs to the checkout POST.
    public function make_payments(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $attempt = $request->session()->get('pesapal_checkout');
        if (!$attempt || $attempt['cart'] !== Payment::cartKey()) {
            return redirect()->route('checkout');
        }

        $payment = isset($attempt['url'])
            ? Payment::where('transactionid', $attempt['reference'])->where('user_id', Auth::id())->first()
            : null;

        if (!isset($attempt['url']) && !$payment) {
            return view('shop.offline-order', [
                'reference' => $attempt['reference'],
                'cartItems' => \Cart::getContent(),
                'totals' => cart_totals(),
            ]);
        }

        return view('shop.checkout-payment', [
            'payment' => $payment,
            'url' => $payment?->status === 'PENDING' ? $attempt['url'] : null,
        ]);
    }

    private function startPayment(Request $request, Pesapal $gateway): void
    {
        $customer = $request->user();
        $totals = cart_totals();
        $cart = Payment::cartKey();
        $attempt = $request->session()->get('pesapal_checkout');
        if ($attempt && $attempt['cart'] === $cart && isset($attempt['url'])) {
            $status = Payment::where('transactionid', $attempt['reference'])->value('status');
            if (in_array($status, ['PENDING', 'Confirmed'], true)) {
                return;
            }
            $attempt = null;
        }

        // Reuse the reference after an ambiguous timeout so Pesapal can deduplicate the retry.
        if (!$attempt || $attempt['cart'] !== $cart) {
            $attempt = ['cart' => $cart, 'reference' => (string) Str::uuid()];
            $request->session()->put('pesapal_checkout', $attempt);
        }

        try {
            $result = $gateway->submit($customer, $attempt['reference'], $totals['total']);
            $order = DB::transaction(function () use ($customer, $attempt, $result, $totals) {
                $order = orders::createOrder($totals['total']);
                $payment = new Payment;
                $payment->businessid = 1;
                $payment->transactionid = $attempt['reference'];
                $payment->trackingid = $result['tracking'];
                $payment->status = 'PENDING';
                $payment->amount = $totals['total'];
                $payment->currency = 'KES';
                $payment->user_id = $customer->id;
                $payment->order_id = $order->id;
                $payment->save();

                return $order;
            });
        } catch (\Throwable $error) {
            report($error);
            return;
        }
        $request->session()->put('pesapal_checkout', $attempt + ['url' => $result['url']]);

        // Mail delivery must not prevent a shopper from opening an existing payment.
        rescue(fn () => ReplyMessage::mailclient($customer->email, $customer->name, $order->id,
            $totals['shipping'], $totals['total']));
        rescue(fn () => ReplyMessage::mailmerchant($customer->email, $customer->name, $customer->mobile));
    }

    public function update(Request $request, Pesapal $gateway)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (\Cart::getContent()->isEmpty()) {
            return redirect()->route('cart.list');
        }

        $details = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users')->ignore(Auth::id())],
            'mobile' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'terms' => 'accepted',
        ]);
        unset($details['terms']);
        DB::table('users')->where('id', Auth::id())->update($details);

        $this->startPayment($request, $gateway);

        return redirect()->route('payment');
    }

    public function searchsite(Request $request)
    {
        $url = url('/');
        $keywords = '';
        $category = $request->category;
        $search = $request->keyword;


        $Products = DB::table('products')->where('name', 'like', '%' . $request->keyword . '%')->paginate(200);
        $page_name = $request->search;
        $page_title = $request->search;
        $search_results = $search;
        $search_results_category = 'All Categories';


            SEOMeta::setTitle(''.$search.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
            SEOMeta::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            SEOMeta::setCanonical(''.$url.'/e-commerce/product/tags/'.$search.'');

            OpenGraph::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            OpenGraph::setTitle(''.$search.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
            OpenGraph::setUrl(''.$url.'/e-commerce/product/tags/'.$search.'');
            OpenGraph::addProperty('type', 'articles');

            TwitterCard::setTitle(''.$search.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
            TwitterCard::setSite('@RoyaltechC');

            JsonLd::setTitle(''.$search.' In Kenya | RoyalTech Computers Limited | Laptops Hire in Kenya');
            JsonLd::setDescription('Desktop Computers in Nairobi,Laptops,Audio and Video,Accessories,Bag Collection,Cameras and Accessories affordable computer accessories');
            JsonLd::addImage(''.$url.'/uploads/Royaltech-Original-1.png');

            $title = $page_title;

            // Call Route
            // return redirect()->route('search-results', ['ProductsTag'=>$ProductsTag,'ProductsBrand'=>$ProductsBrand,'ProductsCategory'=>$ProductsCategory]);

            return view('shop.index', compact('title','page_title','keywords', 'Products', 'page_name', 'search_results', 'search_results_category','search'));







    }
}
