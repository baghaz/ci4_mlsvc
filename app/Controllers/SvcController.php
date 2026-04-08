<?php

namespace App\Controllers;

use App\Models\AppReviewModel;
use Phpml\Classification\Svc;
use Phpml\SupportVectorMachine\Kernel;

class SvcController extends BaseController
{
    public function index()
    {
        $model = new AppReviewModel();
        
        // Get all data for training
        $allData = $model->getScoresAndThumbsUp();
        
        if (empty($allData)) {
            return view('svc_view', [
                'data' => [], 
                'error' => 'No data available for training.',
                'pager' => '',
                'currentPage' => 1,
                'totalData' => 0
            ]);
        }

        // Prepare data for training
        $samples = [];
        $labels = [];
        foreach ($allData as $row) {
            $samples[] = [(int)$row['thumbsUpCount']];
            $labels[] = (int)$row['score'];
        }

        // Train the SVC model
        $classifier = new Svc(Kernel::RBF, 10000, 3, null, 0.0, 0.001, 100, true, true);
        $classifier->train($samples, $labels);

        // Get paginated data for display
        $perPage = 3;
        $currentPage = $this->request->getVar('page') ?? 1;
        
        // CodeIgniter's built-in paginate method
        $pagedData = $model->paginate($perPage, 'default', $currentPage);
        $pager = $model->pager; // Get the pager instance

        // Generate predictions for the current page data
        $predictedData = [];
        foreach ($pagedData as $row) {
            // Convert object to array if necessary
            if (is_object($row)) {
                $row = (array)$row;
            }
            $thumbsUpCount = (int)$row['thumbsUpCount']; // Access as array element
            $prediction = $classifier->predict([[$thumbsUpCount]]);
            $probability = $classifier->predictProbability([[$thumbsUpCount]]);
            
            $row['prediction'] = $prediction[0] ?? 'N/A';
            $row['probability'] = $probability[0] ?? [];
            
            $predictedData[] = $row;
        }

        return view('svc_view', [
            'data' => $predictedData,
            'pager' => $pager,
            'currentPage' => $currentPage,
            'totalData' => $model->countAll() // Get total count for display
        ]);
    }

    public function testDisplay()
    {
        $model = new AppReviewModel();
        $data['items'] = $model->getScoresAndThumbsUp();
        return view('test_display_view', $data);
    }

    public function contohsvc(){
    // $classifier = new SVC(Kernel::LINEAR, $cost = 1000);
    // $classifier = new SVC(Kernel::RBF, $cost = 1000, $degree = 3, $gamma = 6);
    // $samples = [[1, 3], [1, 4], [2, 4], [3, 1], [4, 1], [4, 2]];
    // $labels = ['a', 'a', 'a', 'b', 'b', 'b'];

    // $classifier = new SVC(Kernel::LINEAR, $cost = 1000);
    // $classifier->train($samples, $labels);
    // $hasil = $classifier->predict([3, 2]);
    // // return 'b'

    // $hasil1 = $classifier->predict([[3, 2], [1, 5]]);
    // // return ['b', 'a']

    // print($hasil."<br>".json_encode($hasil1)."<br>");

    //probability estimation
    $samples1 = [[1, 3], [1, 4], [2, 4], [3, 1], [4, 1], [4, 2]];
$labels1 = ['a', 'a', 'a', 'b', 'b', 'b'];

$classifier1 = new SVC(
    Kernel::LINEAR, // $kernel
    1.0,            // $cost
    3,              // $degree
    null,           // $gamma
    0.0,            // $coef0
    0.001,          // $tolerance
    100,            // $cacheSize
    true,           // $shrinking
    true            // $probabilityEstimates, set to true
);
$classifier1->train($samples1, $labels1);
// $hasil2 = json_encode($classifier1->predictProbability([3, 2]), JSON_PRETTY_PRINT);
// print('<pre>'.$hasil2.'</pre>');
// return ['a' => 0.349833, 'b' => 0.650167]
$result = $classifier1->predictProbability([[3, 2], [1, 5]]);
echo '<pre>' . json_encode($result, JSON_PRETTY_PRINT) . '</pre>';

//   ['a' => 0.349833, 'b' => 0.650167],
//   ['a' => 0.922664, 'b' => 0.0773364],

   } 

}