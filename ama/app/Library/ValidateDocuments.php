<?php
namespace App\Library;
use App\Models\ApplicantDocument;


class ValidateDocuments
{
 

    public $type="S";
    public $applicantID=53;
    public $sort=0;

    function __construct(string $type, int $applicantID, int $sort )
    {
        $this->type=$type;
        $this->applicantID=$applicantID;
        $this->sort=$sort;
    }
    

    public function __set($key, $value){
        $this->$key=$value;
    }



    public function social()
    {
        $message="";
        $error=0;
        $document = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$this->applicantID)
        ->where('document_types.type','=',$this->type)
        ->pluck('document_types.id')->toArray();
        var_dump($this->sort);
        if($this->sort==1){

            for ($i=1; $i < 8; $i++) { 
                if(!in_array($i,$document)){
                    $message.=" <br> * ".$this->documents($i);
                    $error=1;
                    
                }
            }
            $data= array();
            $data['error']=$error;
            $data['message']=$message;
            return $data;
        }


    }
    public function documents($cod){

        $doc = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',61)
        ->where('document_types.type','=','S')
        ->pluck('document_types.name')->toArray();
        return $doc[0];
    }
        
}