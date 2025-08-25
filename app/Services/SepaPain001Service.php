<?php

namespace App\Services;

use App\Models\Settlement;
use SimpleXMLElement;

class SepaPain001Service
{
    public function generate(Settlement $settlement, array $creditor): string
    {
        // Basis-XML
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?>
<Document xmlns="urn:iso:std:iso:20022:tech:xsd:pain.001.001.03"></Document>');

        $CstmrCdtTrfInitn = $xml->addChild('CstmrCdtTrfInitn');
        $GrpHdr = $CstmrCdtTrfInitn->addChild('GrpHdr');
        $GrpHdr->addChild('MsgId', 'SETTLEMENT-'.$settlement->id);
        $GrpHdr->addChild('CreDtTm', now()->toIso8601String());
        $GrpHdr->addChild('NbOfTxs', '1');
        $GrpHdr->addChild('CtrlSum', number_format($settlement->total_minor / 100, 2, '.', ''));

        $InitgPty = $GrpHdr->addChild('InitgPty');
        $InitgPty->addChild('Nm', $creditor['name']);

        $PmtInf = $CstmrCdtTrfInitn->addChild('PmtInf');
        $PmtInf->addChild('PmtInfId', 'PMT-'.$settlement->id);
        $PmtInf->addChild('PmtMtd', 'TRF');
        $PmtInf->addChild('BtchBookg', 'true');
        $PmtInf->addChild('NbOfTxs', '1');
        $PmtInf->addChild('CtrlSum', number_format($settlement->total_minor / 100, 2, '.', ''));

        $PmtTpInf = $PmtInf->addChild('PmtTpInf');
        $SvcLvl = $PmtTpInf->addChild('SvcLvl');
        $SvcLvl->addChild('Cd', 'SEPA');

        $PmtInf->addChild('ReqdExctnDt', now()->addDays(1)->format('Y-m-d'));

        $Dbtr = $PmtInf->addChild('Dbtr');
        $Dbtr->addChild('Nm', $creditor['name']);
        $DbtrAcct = $PmtInf->addChild('DbtrAcct');
        $DbtrAcct->addChild('Id')->addChild('IBAN', $creditor['iban']);
        $DbtrAgt = $PmtInf->addChild('DbtrAgt');
        $DbtrAgt->addChild('FinInstnId')->addChild('BIC', $creditor['bic']);

        // Nur eine Zahlung pro Settlement (Händler)
        $CdtTrfTxInf = $PmtInf->addChild('CdtTrfTxInf');
        $PmtId = $CdtTrfTxInf->addChild('PmtId');
        $PmtId->addChild('EndToEndId', 'SET-'.$settlement->id);

        $Amt = $CdtTrfTxInf->addChild('Amt');
        $Amt->addChild('InstdAmt', number_format($settlement->total_minor / 100, 2, '.', ''))
            ->addAttribute('Ccy', 'EUR');

        $CdtrAgt = $CdtTrfTxInf->addChild('CdtrAgt');
        $CdtrAgt->addChild('FinInstnId')->addChild('BIC', $settlement->merchant->bic ?? 'DUMMYBIC');

        $Cdtr = $CdtTrfTxInf->addChild('Cdtr');
        $Cdtr->addChild('Nm', $settlement->merchant->name ?? 'Unbekannt');

        $CdtrAcct = $CdtTrfTxInf->addChild('CdtrAcct');
        $CdtrAcct->addChild('Id')->addChild('IBAN', $settlement->merchant->iban ?? 'DE00000000000000000000');

        return $xml->asXML();
    }
}
