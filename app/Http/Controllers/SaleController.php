<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\SaleAgent;
use App\Models\SaleTarget;

class SaleController extends Controller
{
    public function getListSaleAgents()
    {
        $periodFromDt = new \DateTime('midnight first day of this month');
        $periodToDt = new \DateTime('midnight last day of this month');
      //  dd($periodToDt->format('Y-m-d H:i:s'));

        $saleAgents = [];
        $dataSaleAgents = SaleAgent::query()
            ->select('sale_agent.*')
            ->addSelect([
                'current_target' => SaleTarget::query()
                    ->selectRaw('SUM(amount_target)')
                    ->whereColumn('sale_agent_id', 'sale_agent.id')
                    ->whereDate('start_date', '>=', $periodFromDt->format('Y-m-d H:i:s'))
                    ->whereDate('end_date', '<=', $periodToDt->format('Y-m-d H:i:s'))
                ,
                'current_sale' => Sale::query()
                    ->selectRaw('SUM(amount)')
                    ->whereColumn('sale_agent_id', 'sale_agent.id')
                    ->whereBetween('sale_date',  [$periodFromDt->format('Y-m-d H:i:s'),$periodToDt->format('Y-m-d H:i:s')])
            ])
            ->get();
        $totalTarget = 0;
        $totalSale = 0;
        $totalTargetAchieved = 0;

        foreach ($dataSaleAgents as $dataSaleAgent) {

            $targetAchieved = !empty($dataSaleAgent->current_target) &&  !empty($dataSaleAgent->current_sale) ? ($dataSaleAgent->current_sale / $dataSaleAgent->current_target) * 100 : 0.00;;
            $saleAgents[] = [
                            'agentId' => $dataSaleAgent->id,
                            'name' => $dataSaleAgent->name ,
                            'current_target'=> $dataSaleAgent->current_target,
                            'current_sale' => $dataSaleAgent->current_sale,
                            'targetAchieved' => $targetAchieved,
                        ];
            $totalTarget += $dataSaleAgent->current_target;
            $totalSale += $dataSaleAgent->current_sale;
            $totalTargetAchieved += $targetAchieved;
        }
        array_multisort(
            array_column($saleAgents, 'targetAchieved'), SORT_ASC,
            $saleAgents
        );

        return view('sale-agent/list-sale-agent',[
            'saleAgents' => $saleAgents,
            'totalTarget' => $totalTarget,
            'totalSale' => $totalSale,
            'totalTargetAchieved' => $totalTargetAchieved,
        ]);
    }


    public function addSaleTarget(Request $request,int $saleAgentId){

        $saleAgent = SaleAgent::query()->find($saleAgentId);
        return view('sale-target/form-sale-target',[
            'saleAgent' => $saleAgent
        ]);
    }
    public function saveSaleTarget(Request $request){

        $newSaleTarget = new SaleTarget();

        $newSaleTarget->amount_target = $request->amount_target;
        $newSaleTarget->sale_agent_id = $request->sale_agent_id;
        $newSaleTarget->start_date = $request->start_date;
        $newSaleTarget->end_date = $request->end_date;

        $newSaleTarget->save();

        return redirect()->route('listSaleAgents');
    }

    public function editSaleTarget(Request $request,int $saleAgentId){

        $periodFromDt = new \DateTime('midnight first day of this month');
        $periodToDt = new \DateTime('midnight last day of this month');

        $saleTarget = SaleTarget::query()
            ->select('sale_target.*')
            ->where('sale_agent_id', '=', $saleAgentId)
            ->whereDate('start_date', '>=', $periodFromDt->format('Y-m-d H:i:s'))
            ->whereDate('end_date', '<=', $periodToDt->format('Y-m-d H:i:s'))
            ->first();

        if(empty($saleTarget)){
            throw new \Exception('Sale target not found');
        }
        return view('sale-target/edit-form-sale-target',[
            'saleTarget' => $saleTarget
        ]);
    }
    public function updateSaleTarget(Request $request,int $saleTargetId){

        $saleTarget = SaleTarget::query()->find($saleTargetId);

        $saleTarget->amount_target = $request->amount_target;
        $saleTarget->start_date = $request->start_date;
        $saleTarget->end_date = $request->end_date;

        $saleTarget->save();
        return redirect()->route('listSaleAgents');
    }
}
