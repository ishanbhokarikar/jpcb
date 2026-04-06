<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Home Controller
 * Serves the main JPCB website pages.
 */
class Home extends Controller
{
    /**
     * An array of helpers to be loaded automatically upon class instantiation.
     */
    protected $helpers = ['url', 'html', 'text'];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
    }

    /**
     * Home page.
     */
    public function index(): string
    {
        $data = [
            'title'       => 'The Jalgaon Peoples Co-Op. Bank Ltd. | Trusted Banking Since 1933',
            'description' => 'Your trusted banking partner for Savings, Fixed Deposits, Loans, Agri Finance, MSME Banking & Digital Payments in Maharashtra.',

            'notices' => [
                [
                    'date'  => '28 Mar 2026',
                    'title' => 'Revised Interest Rates on Fixed Deposits effective from 01 Apr 2026',
                    'type'  => 'Rate Change',
                    'href'  => '#notice-1',
                ],
                [
                    'date'  => '20 Mar 2026',
                    'title' => 'Holiday notice for Gudi Padwa – Branch services affected',
                    'type'  => 'Holiday',
                    'href'  => '#notice-2',
                ],
                [
                    'date'  => '15 Mar 2026',
                    'title' => 'New branch opening at Nashik Road – Now operational',
                    'type'  => 'Announcement',
                    'href'  => '#notice-3',
                ],
                [
                    'date'  => '10 Mar 2026',
                    'title' => 'DICGC Insurance premium payment completed for Q4 FY26',
                    'type'  => 'Regulatory',
                    'href'  => '#notice-4',
                ],
                [
                    'date'  => '01 Mar 2026',
                    'title' => 'Locker rent revision notification – Effective 01 Apr 2026',
                    'type'  => 'Service Update',
                    'href'  => '#notice-5',
                ],
            ],

            'ticker' => [
                'New FD rates effective from 01 Apr 2026',
                'Report fraud at 1800-XXX-XXXX (Toll Free)',
                'Digital payments assistance available at all branches',
                'Apply for MSME loans with zero processing fee till 30 Jun 2026',
            ],

            'branches' => [
                [
                    'name'    => 'Jalgaon Main Branch',
                    'address' => 'Near Railway Station, Jalgaon – 425001',
                    'phone'   => '0257-2220055',
                    'hours'   => 'Mon–Sat: 10:00 AM – 4:00 PM',
                    'hasATM'  => true,
                ],
                [
                    'name'    => 'Nashik Road Branch',
                    'address' => 'Shop No. 5-6, Shivaji Nagar, Nashik – 422101',
                    'phone'   => '0253-2310055',
                    'hours'   => 'Mon–Sat: 10:00 AM – 4:00 PM',
                    'hasATM'  => true,
                ],
                [
                    'name'    => 'Dhule Branch',
                    'address' => 'Deopur Road, Near Bus Stand, Dhule – 424001',
                    'phone'   => '02562-220055',
                    'hours'   => 'Mon–Sat: 10:00 AM – 4:00 PM',
                    'hasATM'  => false,
                ],
            ],

            'products' => [
                [
                    'icon'     => 'piggy-bank',
                    'title'    => 'Savings Account',
                    'features' => ['Zero balance options available', 'Attractive interest rates', 'Digital payments enabled'],
                    'href'     => '#savings',
                ],
                [
                    'icon'     => 'landmark',
                    'title'    => 'Fixed Deposit',
                    'features' => ['Flexible tenure options', 'Senior citizen benefits', 'Loan against FD facility'],
                    'href'     => '#fd',
                ],
                [
                    'icon'     => 'hand-coins',
                    'title'    => 'Loans',
                    'features' => ['Vehicle, Gold & Business', 'Quick processing', 'Competitive interest rates'],
                    'href'     => '#loans',
                ],
                [
                    'icon'     => 'building-2',
                    'title'    => 'MSME Banking',
                    'features' => ['Business loans & overdraft', 'Cash management', 'Trade finance support'],
                    'href'     => '#msme',
                ],
                [
                    'icon'     => 'tractor',
                    'title'    => 'Agri Finance',
                    'features' => ['Kisan Credit Card', 'Crop & equipment loans', 'Subsidized rates'],
                    'href'     => '#agri',
                ],
                [
                    'icon'     => 'credit-card',
                    'title'    => 'Cards & Digital',
                    'features' => ['RuPay Debit Cards', 'UPI & digital payments', 'SMS & mobile alerts'],
                    'href'     => '#cards',
                ],
            ],

            'quickActions' => [
                ['icon' => 'user-plus',     'title' => 'Open Account',       'desc' => 'Start banking',        'href' => '#open-account',    'alert' => false],
                ['icon' => 'wallet',        'title' => 'Deposit Products',   'desc' => 'FD, RD & more',        'href' => '#deposits',        'alert' => false],
                ['icon' => 'calculator',    'title' => 'EMI Calculator',     'desc' => 'Plan repayments',      'href' => '#emi-calculator',  'alert' => false],
                ['icon' => 'percent',       'title' => 'Interest Rates',     'desc' => 'Current rates',        'href' => '#rates',           'alert' => false],
                ['icon' => 'smartphone',    'title' => 'Mobile Banking',     'desc' => 'Bank on phone',        'href' => '#mobile-banking',  'alert' => false],
                ['icon' => 'send',          'title' => 'UPI / RTGS / NEFT', 'desc' => 'Fund transfers',       'href' => '#rtgs-neft',       'alert' => false],
                ['icon' => 'map-pin',       'title' => 'ATM Locator',        'desc' => 'Find nearby ATM',      'href' => '#branch-locator',  'alert' => false],
                ['icon' => 'credit-card',   'title' => 'Block ATM Card',     'desc' => 'Emergency block',      'href' => '#block-card',      'alert' => true],
                ['icon' => 'file-text',     'title' => 'Positive Pay',       'desc' => 'Cheque security',      'href' => '#positive-pay',    'alert' => false],
                ['icon' => 'receipt',       'title' => 'Service Charges',    'desc' => 'View fees',            'href' => '#charges',         'alert' => false],
                ['icon' => 'headphones',    'title' => 'Customer Support',   'desc' => "We're here to help",  'href' => '#contact',         'alert' => false],
                ['icon' => 'alert-circle',  'title' => 'Lodge Complaint',    'desc' => 'File a grievance',     'href' => '#complaints',      'alert' => true],
            ],

            'grievanceSteps' => [
                [
                    'step'        => 1,
                    'icon'        => 'headphones',
                    'title'       => 'Contact Bank Support',
                    'description' => 'Call our helpline or visit your nearest branch. We aim to resolve issues within 7–15 working days.',
                    'timeline'    => 'Response within 7–15 days',
                    'action'      => 'Call 0257-2220055',
                    'href'        => 'tel:02572220055',
                    'external'    => false,
                ],
                [
                    'step'        => 2,
                    'icon'        => 'user-check',
                    'title'       => 'Escalate to Nodal Officer',
                    'description' => 'If not satisfied, escalate your complaint to our Nodal Officer for grievance redressal.',
                    'timeline'    => 'Response within 30 days',
                    'action'      => 'Email Nodal Officer',
                    'href'        => 'mailto:nodal@jpcb.in',
                    'external'    => false,
                ],
                [
                    'step'        => 3,
                    'icon'        => 'building',
                    'title'       => 'Approach RBI CMS',
                    'description' => 'If still unresolved after 30 days, file a complaint with RBI through the Complaint Management System.',
                    'timeline'    => 'After 30 days',
                    'action'      => 'Visit RBI CMS Portal',
                    'href'        => 'https://cms.rbi.org.in',
                    'external'    => true,
                ],
            ],
        ];

        return view('home/index', $data);
    }

    /**
     * Search handler (GET only – no sensitive data).
     */
    public function search(): string
    {
        $query = $this->request->getGet('q');

        // Sanitize: strip tags and limit length
        $query = strip_tags((string) $query);
        $query = substr($query, 0, 200);

        // In production this would query a database or search index.
        // For now, redirect back to home with query param preserved.
        return redirect()->to(site_url('/'))->send();
    }
}
