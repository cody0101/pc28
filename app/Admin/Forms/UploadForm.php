<?php

namespace App\Admin\Forms;

use App\Models\Numbers;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Form;
use Dcat\Admin\Contracts\LazyRenderable;
use Dcat\EasyExcel\Excel;
use Illuminate\Support\Facades\Log;

class UploadForm extends Form implements LazyRenderable
{
    use LazyWidget;

    // 使用异步加载功能
    protected function authorize($user): bool
    {
        return true;
    }
    public function failedAuthorization()
    {
        return $this->response()->error(__('admin.deny'));
    }
    // 处理请求
    public function handle(array $input)
    {
        // 获取外部传递参数
//        $id = $this->payload['id'] ?? null;
//        $id = Helper::array($input['id'] ?? null);

        // 表单参数
        $category_id = $this->payload['category_id'] ?? null;
        $file = $input['file'] ?? '';
        if(!$file){
            return $this->response()->error('请上传文件，或者点击上传按钮！');
        }
        $headings = ['feature1', 'feature2', 'intro', 'number'];

// 导入xlsx
        $path = public_path('uploads/' . $file);
        $allSheets = Excel::import($path)->headings($headings)->first()->toArray();
//        $array = $allSheets['Sheet1'];
//        $array = $allSheets['Sheet1'];
        $inserts = [];
        foreach ($allSheets as $item){
            if(Numbers::query()->where('number',$item['number'])->count() > 0){
                continue;
            }

            $inserts[] = [
                'feature1'=>$item['feature1'],
                'feature2'=>$item['feature2'],
                'intro'=>$item['intro'],
                'number'=>$item['number'],
                'status'=>0,
                'category_id'=>$category_id,
                'created_at'=>date('Y-m-d H:i:s'),
            ];
        }
        $res = Numbers::query()->insert($inserts);
        if($res){
            return $this->response()->success('成功')->refresh();
        }else{
            return $this->response()->error('请上传文件，或者点击上传按钮！');
        }

    }

    public function form()
    {
        // 获取外部传递参数
        $this->file('file','excel上传')->autoUpload()->accept('xlsx')->help('只允许上传xlsx格式的文件');
    }

}
