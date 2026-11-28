@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6 px-4 sm:px-0">
        <x-admin.v3.distribution-subnav active="hosted-sites" />

        <section class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-amber-950">
            <h1 class="text-xl font-semibold">托管渠道站点尚未启用</h1>
            <p class="mt-3 leading-7">当前实例的 <code>GEOFLOW_HOSTED_SITES_ENABLED</code> 为关闭状态。此页面现在可以查看，但创建和发布托管站点仍不可用。</p>
            <p class="mt-3 leading-7">启用前需完成托管根域、通配 DNS、HTTPS 证书、Nginx 与可信代理配置，并按部署手册检查主站和子站 Host 隔离。</p>
            <a href="{{ route('admin.distribution.index') }}" class="mt-5 inline-flex min-h-10 items-center rounded-lg bg-white px-4 text-sm font-medium text-amber-950 ring-1 ring-amber-300 hover:bg-amber-100">返回分发管理</a>
        </section>
    </div>
@endsection
