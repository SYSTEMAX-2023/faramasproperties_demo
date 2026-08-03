<?php

namespace App\Http\Controllers;

use App\Mail\GeneralMail;
use App\Mail\InvoiceMail;
use App\Models\Contract;
use App\Models\InvoiceItem;
use App\Models\Notification;
use App\Models\PaymentReminder;
use App\Models\PaymentSchedule;
use App\Models\PaymentScheduleItem;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\Log;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Mail;

class HomeController extends Controller
{
    public function test()
    {
        return view('test.test');
    }
    public function sample_print()
    {
        $file_name = time() . '_' . \Str::slug("Hello Hello Tanzania") . '.docx';
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, view('pdf.test'));
        // $section->addHtml($section,view('pdf.test'));
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        try {
            $objWriter->save(storage_path($file_name));
        } catch (Exception $e) {
        }
        return response()->download(storage_path($file_name));
    }

    public function send()
    {
        $tasks_controller = new HomeController;
        // Use other controller's method in this controller's method
        return  $tasks_controller->sms('255717212747', "Hello Madam, We are going on well");
    }

    public function sms($phone, $msg)
    {
        // return $postData;
        $phone = '255' . substr(trim($phone), -9);
        $Url = 'https://apisms.beem.africa/v1/send';

        $response = Http::withHeaders([
            "Authorization" => "Basic MjZhYzFiMGQzMzk5OGQ4ZDpNbVJrTkRVMVpETmpaR0k1T1RJNE5XRXdOamd6WVdZeU5XSmlabVJpWXpBeU1XWXpOakUwTlRjME5UazBZVFl5TkRNMVptWXhNakV6TWpKall6UmhNUT09",
            "accept"        => "application/json",
            "content-type"  => "application/json",
        ])->withOptions(["verify" => false])->withBody('{
            "source_addr":"palmvillage",
            "encoding": 0,
            "schedule_time" :"",
            "message" : "' . $msg . '",
            "recipients" : [
                {"recipient_id" :"1" ,
            "dest_addr":"' . $phone . '"}
            ]
        }', 'json')->post($Url);

        return $response->json();
    }

    public function email($email)
    {
        Mail::to($email['receiver'])
        // ->cc($email['cc'])
        ->queue(new GeneralMail($email));
    }

    public function home()
    {
        $data['level'] = 22;
        return view('pages.home', compact('data'));
    }
    public function login()
    {
        $data['level'] = 22;
        return view('auth.login', compact('data'));
    }
    // public function test()
    // {
    //     $data['level'] = 22;
    //     return view('test.test', compact('data'));
    // }
    public function json()
    {

        $inactive_tenants = \DB::table('tenant_details')->where(function ($query) {
            $query->where('cn_status', '!=', 1)
                ->orWhere('cn_end_date', '<', Carbon::now()->format('Y-m-s H:i:s'));
        })->whereNotIn('tn_id', function ($query) {
            $query->where('cn_status', '=', 1)
                ->where('cn_end_date', '>', Carbon::now()->format('Y-m-s H:i:s'))->select('tn_id')->from('tenant_details');
        })->select(\DB::raw("count(distinct tn_id) as total"))
            ->value('total');

        $all_tenants = Contract::count();
        // 'Tenants Registered', 'Invoies Created', 'Payments Done', 'Records Created'
        $data[] = $all_tenants;
        $data[] = $all_tenants - $inactive_tenants;
        $data[] = $inactive_tenants;
        return $data;
    }

    public function custom()
    {
        $inactive_tenants = \DB::table('tenant_details')->where(function ($query) {
            $query->where('cn_status', '!=', 1)
                ->orWhere('cn_end_date', '<', Carbon::now()->format('Y-m-s H:i:s'));
        })->whereNotIn('tn_id', function ($query) {
            $query->where('cn_status', '=', 1)
                ->where('cn_end_date', '>', Carbon::now()->format('Y-m-s H:i:s'))->select('tn_id')->from('tenant_details');
        })->select(\DB::raw("count(distinct tn_id) as total"))
            ->value('total');

        $all_tenants = Contract::count();
        // 'Tenants Registered', 'Invoies Created', 'Payments Done', 'Records Created'
        $data[] = $all_tenants;
        $data[] = $all_tenants - $inactive_tenants;
        $data[] = $inactive_tenants;
        return $data;
    }

    public function penalties(Request $request)
    {
        $inputs            = request()->all();
        $test_date         = new Carbon($inputs['test_date']);
        $payment_schedules = PaymentSchedule::where('due_date', '<', $test_date)->get();

        foreach ($payment_schedules as $ps) {
            $due_date       = new Carbon($ps->due_date);
            $paid_amount    = $ps->payments->sum('amount');
            $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
            $amount_diff    = max($invoice_amount - $paid_amount, 0);
            $max_penalty    = $ps->payment_schedule_items->max('penalty_count') ?? 0;
            $dateDiffMonths = $test_date->diffInMonths($due_date);
            $dateDiffDays   = $test_date->diffInDays($due_date);
            $ppc            = Setting::where('code', 'PENALTY_PERCENT_PER_MONTH')->pluck('value')->first();

            if ($paid_amount < $invoice_amount && $dateDiffDays >= 1 && $max_penalty < $dateDiffMonths) {
                $payment_schedule_item_input['payment_schedule_id'] = $ps->id;
                $payment_schedule_item_input['description']         = 'Late Payment Penalty - ' . Carbon::parse($test_date)->format('F');
                $payment_schedule_item_input['quantity']            = 1;
                $payment_schedule_item_input['unit_amount']         = $amount_diff * $ppc * 0.01;
                $payment_schedule_item_input['total_amount']        = $amount_diff * $ppc * 0.01;
                $payment_schedule_item_input['penalty_count']       = $max_penalty + 1;
                $payment_schedule_item                              = PaymentScheduleItem::create($payment_schedule_item_input);

                $invoiceItemInput['invoice_id']               = $ps->invoice->id;
                $invoiceItemInput['payment_schedule_id']      = $ps->id;
                $invoiceItemInput['invoice_item_category_id'] = 92;
                $invoiceItemInput['item_name']                = $payment_schedule_item->description;
                $invoiceItemInput['quantity']                 = $payment_schedule_item->quantity;
                $invoiceItemInput['unit_amount']              = $payment_schedule_item->unit_amount;
                $invoiceItemInput['total_amount']             = $payment_schedule_item->total_amount;
                $invoiceItem                                  = InvoiceItem::create($invoiceItemInput);
                Mail::to($ps->invoice->tenant->email_personal)->queue(new InvoiceMail($ps->invoice));
            }
        }
        return back();
    }
    

public function sendReminderEmail()
{
    $toEmail = 'jhnsnjr1177@gmail.com';
    $subject = 'Simple Reminder Email';
    $body = "Hello,\n\nThis is a simple reminder email sent from Laravel without using a view.\n\nRegards,\nYour App";

    Mail::raw($body, function ($message) use ($toEmail, $subject) {
        $message->to($toEmail)
                ->subject($subject);
    });

    echo "Email sent successfully to $toEmail\n";
}


    public function reminderOld()
    {
          

  Log::info('Reminder cron started');
        
        $log['log_type'] = 'CRON_REMINDER_START';
        $log['log_desc'] = 'Cron rEMINDER Log';
        $saved_log = Log::create($log);
         Log::info('Reminder cron started');
        
        // $test_date = Carbon::parse($inputs['test_date'])->format('Y-m-d');
        $test_date = Carbon::now()->format('Y-m-d');
        $prs = PaymentReminder::where('run_date', '<', $test_date)->where('status', '!=', 1)->get();
        $contracts = Contract::where('end_date', '<', Carbon::parse($test_date)->addDays(7))->get();

        foreach ($contracts as $c) {
            $count = Notification::where('item_id', $c->id)->where('notification_type_id', 89)->count();
            if ($count < 1) {
                $notification_input['title']                = 'Contract Due';
                $notification_input['text']                 = 'Contract No. ' . $c->id . ', ' . $c->name . ' for Property : ' . $c->property->name . ' is due
                to expire on ' . Carbon::parse($c->end_date)->format('d F Y');
                $notification_input['notification_type_id'] = 89;
                $notification_input['status']               = 1;
                $notification_input['item_id']              = $c->id;
                Notification::create($notification_input);
            }
        }

        $contractsWeek = Contract::where('start_date', '<', Carbon::parse($test_date)->addDays(7))->get();
        

        foreach ($contractsWeek as $c) {
            $count = Notification::where('item_id', $c->id)->where('notification_type_id', 91)->count();
            if ($count < 1 && isset($c->property)) {
                $notification_input['title']                = 'Contract Start Week Reminder';
                $notification_input['text']                 = 'Contract No. ' . $c->id . ', ' . $c->name . ' for Property : ' . $c->property->name . ' is to start on ' . Carbon::parse($c->end_date)->format('d F Y');
                $notification_input['notification_type_id'] = 91;
                $notification_input['status']               = 1;
                $notification_input['item_id']              = $c->id;
                Notification::create($notification_input);
            }
        }

        $contractsDay      = Contract::where('start_date', '<', Carbon::parse($test_date)->addDays(1))->get();
        foreach ($contractsWeek as $c) {
            $count = Notification::where('item_id', $c->id)->where('notification_type_id', 92)->count();
            if ($count < 1 && isset($c->property)) {
                $notification_input['title']                = 'Contract Start Day Reminder';
                $notification_input['text']                 = 'Contract No. ' . $c->id . ', ' . $c->name . ' for Property : ' . $c->property->name . ' is to start on ' . Carbon::parse($c->end_date)->format('d F Y');
                $notification_input['notification_type_id'] = 92;
                $notification_input['status']               = 1;
                $notification_input['item_id']              = $c->id;
                Notification::create($notification_input);
            }
        }


        foreach ($prs as $pr) {
            if (isset($pr->payment_schedule->invoice) && isset($pr->payment_schedule->contract->property->structure) ) {


        \Log::info('Sending reminder mail for invoice id: ' . $pr->payment_schedule->invoice->id . 
                   ' to email: ' . ($pr->payment_schedule->invoice->tenant->email_personal ?? 'no email'));

                if($pr->payment_schedule->contract->property->structure->contract_template == 'default'){
                    $cc = array("ybsnkya@gmail.com");
                }else{
                    $cc = array("ybsnkya@gmail.com", "helen@shinar.co.tz");
                }

                Mail::to($pr->payment_schedule->invoice->tenant->email_personal ?? 'me@you.all')
                // ->cc($cc)
                ->cc('info@faramasproperties.co.tz')
                ->queue(new InvoiceMail($pr->payment_schedule->invoice));

                $pr->status = 1;
                $pr->update();

                $notification_input['title']                = 'Invoice Reminder Sent';
                $notification_input['text']                 = 'Reminder Sent for Invoice ' . $pr->payment_schedule->invoice->id . ' to ' . $pr->payment_schedule->invoice->tenant->name;
                $notification_input['notification_type_id'] = 87;
                $notification_input['status']               = 1;
                $notification_input['item_id']              = $pr->payment_schedule->invoice->id;

                Notification::create($notification_input);
            }
        }
        // Contract Dues


        // Get All Contracts with Due less than seven days
        // Check if Seven Day Reminder Sent
        // Check if Day Reminder Sent
        $log['log_type'] = 'CRON_REMINDER_END';
        $log['log_desc'] = 'Cron Reminder Log';
        $saved_log = Log::create($log);
        return $saved_log;
 

      //  return back();
    }
    




public function reminder()
{
    
    file_put_contents('/home/faramaspropertie/public_html/cron.log', "Reminder ran at " . now() . "\n", FILE_APPEND);

    try {
    // Log::info('Reminder cron started');

    // // Log start
    // Log::create([
    //     'log_type' => 'CRON_REMINDER_START',
    //     'log_desc' => 'Cron Reminder Started'
    // ]);

    $today = Carbon::today();
    $in7days = $today->copy()->addDays(7);

    /** 1. Contract Ending Soon (within 7 days) */
    $contractsEnding = Contract::whereBetween('end_date', [$today, $in7days])->get();

    foreach ($contractsEnding as $contract) {
        $exists = Notification::where('item_id', $contract->id)
            ->where('notification_type_id', 89)
            ->exists();

        if (!$exists && isset($contract->property)) {
            $text = 'Contract No. ' . $contract->id . ', ' . $contract->name .
                    ' for Property: ' . $contract->property->name .
                    ' is due to expire on ' . Carbon::parse($contract->end_date)->format('d F Y');

            Notification::create([
                'title' => 'Contract Due',
                'text' => $text,
                'notification_type_id' => 89,
                'status' => 1,
                'item_id' => $contract->id,
            ]);

            // Mail::raw($text, function ($message) use ($contract) {
            //     $message->to('jhnsnjr1177@gmail.com')
            //             ->cc(['info@faramasproperties.co.tz', 'ybsnkya@gmail.com'])
            //             ->subject('Contract Ending Soon: ' . $contract->name);
            // });

            // Log::info("Contract Due notification & email sent for Contract ID: {$contract->id}");
        }
    }

    /** 2. Contract Starting This Week */
    $contractsWeek = Contract::whereBetween('start_date', [$today, $in7days])->get();

    foreach ($contractsWeek as $contract) {
        $exists = Notification::where('item_id', $contract->id)
            ->where('notification_type_id', 91)
            ->exists();

        if (!$exists && isset($contract->property)) {
            $text = 'Contract No. ' . $contract->id . ', ' . $contract->name .
                    ' for Property: ' . $contract->property->name .
                    ' is to start on ' . Carbon::parse($contract->start_date)->format('d F Y');

            Notification::create([
                'title' => 'Contract Start Week Reminder',
                'text' => $text,
                'notification_type_id' => 91,
                'status' => 1,
                'item_id' => $contract->id,
            ]);

            // Mail::raw($text, function ($message) use ($contract) {
            //     $message->to('jhnsnjr1177@gmail.com')
            //             ->cc(['info@faramasproperties.co.tz', 'ybsnkya@gmail.com'])
            //             ->subject('Contract Starting This Week: ' . $contract->name);
            // });

            // Log::info("Contract Start Week notification & email sent for Contract ID: {$contract->id}");
        }
    }

    /** 3. Contract Starting Today */
    $contractsToday = Contract::whereDate('start_date', $today)->get();

    foreach ($contractsToday as $contract) {
        $exists = Notification::where('item_id', $contract->id)
            ->where('notification_type_id', 92)
            ->exists();
      
        if (!$exists && isset($contract->property)) {
            $text = 'Contract No. ' . $contract->id . ', ' . $contract->name .
                    ' for Property: ' . $contract->property->name .
                    ' starts today ' . Carbon::parse($contract->start_date)->format('d F Y');
          
            Notification::create([
                'title' => 'Contract Start Day Reminder',
                'text' => $text,
                'notification_type_id' => 92,
                'status' => 1,
                'item_id' => $contract->id,
            ]);

            // Mail::raw($text, function ($message) use ($contract) {
            //     $message->to('jhnsnjr1177@gmail.com')
            //             ->cc(['info@faramasproperties.co.tz', 'ybsnkya@gmail.com'])
            //             ->subject('Contract Starts Today: ' . $contract->name);
            // });

            // Log::info("Contract Start Day notification & email sent for Contract ID: {$contract->id}");
        }
    }

    /** 4. Payment Reminders */
    $paymentReminders = PaymentReminder::where('run_date', '<', $today)
        ->where('status', '!=', 1)
        ->get();
    foreach ($paymentReminders as $pr) {
        if (!isset($pr->payment_schedule, $pr->payment_schedule->invoice, $pr->payment_schedule->contract->property->structure)) {
            // Log::error("Missing data on PaymentReminder ID {$pr->id}, skipping");
            // echo "error 1";
            continue;
        }
        $invoice = $pr->payment_schedule->invoice;
        $tenantEmail = $invoice->tenant->email_personal ?? null;

        if (!$tenantEmail) {
            //   echo "error 2";
            continue;
        }

        // Log::info("Sending invoice reminder for Invoice ID {$invoice->id} to {$tenantEmail}");

        $cc = ['info@faramasproperties.co.tz'];
        // if ($pr->payment_schedule->contract->property->structure->contract_template !== 'default') {
        //     $cc[] = 'helen@shinar.co.tz';
        // }

        Mail::to($tenantEmail)
            ->cc($cc)
            ->send(new InvoiceMail($invoice));

        $pr->status = 1;
        $pr->save();

        Notification::create([
            'title' => 'Invoice Reminder Sent',
            'text' => 'Reminder sent for Invoice ID ' . $invoice->id . ' to ' . $invoice->tenant->name,
            'notification_type_id' => 87,
            'status' => 1,
            'item_id' => $invoice->id,
        ]);

        // Log::info("Invoice reminder email sent & notification saved for Invoice ID: {$invoice->id}");
    }
      file_put_contents('/home/faramaspropertie/public_html/cron.log', "Reminder complete at " . now() . "\n", FILE_APPEND);
    } catch (\Throwable $e) {
        file_put_contents('/home/faramaspropertie/public_html/cron.log', "Reminder error at " . now() . ": " . $e->getMessage() . "\n", FILE_APPEND);
    }

    // Log end
    // Log::create([
    //     'log_type' => 'CRON_REMINDER_END',
    //     'log_desc' => 'Cron Reminder Ended'
    // ]);
    // Log::info('Reminder cron ended');


    return response()->json(['message' => 'Reminder cron executed successfully']);
}

    public function cron_test(){
        $log['log_type'] = 'CRON_TEST';
        $log['log_desc'] = 'Cron Test Log';
        $saved_log = Log::create($log);
        return $saved_log;
    }
}