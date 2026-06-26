<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    /**
     * Task #1 — MySQL
     *
     * For every article, return the dealer(s) with the highest price.
     * When two dealers share the same max price for an article, both rows appear.
     *
     * SQL used:
     *   SELECT s1.article, s1.dealer, s1.price
     *   FROM   shop s1
     *   WHERE  s1.price = (SELECT MAX(s2.price) FROM shop s2 WHERE s2.article = s1.article)
     *   ORDER  BY s1.article
     */
    public function index()
    {
        $sql = <<<'SQL'
            SELECT   s1.article,
                     s1.dealer,
                     s1.price
            FROM     shop  s1
            WHERE    s1.price = (
                         SELECT MAX(s2.price)
                         FROM   shop s2
                         WHERE  s2.article = s1.article
                     )
            ORDER BY s1.article
        SQL;

        $results = DB::select($sql);

        // All rows from shop (for the "all data" table in the view)
        $allRows = DB::table('shop')->orderBy('article')->orderBy('dealer')->get();

        return view('shop.index', compact('results', 'allRows'));
    }
}
