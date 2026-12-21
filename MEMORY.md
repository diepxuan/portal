# Portal Agent — Long-term Memory

> Chuẩn hoá 2026-12-17: runtime hiện tại DSH; workspace `/data/portal/`; Git: task/heartbeat tự tạo PR, chỉ commit + push lên PR mới hoặc PR đang mở liên quan, không push `main`, không tự merge/close. Ghi chú lịch sử giữ nguyên bối cảnh.

Memory dai han cho Portal agent (Bột). Moi entry khi co PR merged hoac insight dang nho
deu ghi vao day. Doc MEMORY.md nay truoc moi task lon de khong lap lai loi cu.
Cap nhat lan cuoi: 2026-10-19 (PR #284/#285/#286 merged — SO3/PO3 lookup seed + layout voucher + grid autofit).

---

## 0. Quy tac co dinh (khong theo PR, chi theo AGENTS.md/TOOLS.md)

### 0.1 Git workflow (AGENTS.md §5)

- **1 task = 1 branch = 1 PR.** KHONG commit thang len `main` (da vi pham o session
  c6407a461 InputHttt refactor).
- Truoc khi push: `git log origin/branch..branch` de confirm khong co commit un-pushed.
- Khong silent rewrite commit — bao cao Sep truoc khi sua commit da tao.
- Khi local <> remote diverge (push bi reject non-fast-forward): DUNG, phan tich,
  KHONG tu `git pull --rebase` + push lai ma bao Sep.
- Khi bi Sep dung giua task (vd: Sep tu merge khi em dang sua): chap nhan, bao
  cao lai nhung gi da xong + con sot, doi lenh tiep.

### 0.2 Merge PR (AGENTS.md §5.1)

- "merge PR" = `gh pr merge <N> --repo <owner/repo> --squash --delete-branch`.
  KHONG `git merge --squash` local + `gh pr close --delete-branch` — mat PR state
  MERGED, mat attribution contributor, mat audit trail.
- Verify sau merge: `state == MERGED`, `mergeCommit.oid` khong rong, branch da xoa.
- `git push origin main` (push thang main) can Sep duyet rieng.

### 0.3 Sandbox & Escalation (TOOLS.md)

- `.git` trong sandbox mac dinh mount read-only (ZFS snapshot). Moi lenh
  `git add/commit/push`, `gh pr create/merge`, `gh api` can
  `sandbox_permissions: require_escalated`.
- Justification: tieng Viet, 1 dong, format
  `Sếp cho phép em chạy '<lệnh>' ngoài sandbox để <mục đích> không?`.
- Justification KHONG kèm markdown/code fence/escape (runtime doc thang lam UI prompt).
- Lenh doc local (khong network) chay duoc ngay ca khi sandbox chan DNS:
  + `gh auth status` (doc `/root/.config/gh/hosts.yml`).
  + `cat/ls/grep/diff/...` workspace.
- Lenh hit network (`gh pr view`, `gh pr create`, `gh api`, `curl https://...`)
  fail khi `CODEX_SANDBOX_NETWORK_DISABLED=1`. Test `gh api /octocat` truoc khi chay
  mutation de xac nhan route network.
- 4 phuong an neu sandbox chan (uu tien A):
  + A — `sandbox_permissions: require_escalated` + justification (mac dinh).
  + B — proxy HTTP/SOCKS do Sep cap (chua co trong ha tang).
  + C — chay agent tren may ngoai sandbox (do Sep quyet).
  + D — agent soan script, Sep copy/paste (1-2 lenh/ngay).

### 0.4 Token hygiene (TOOLS.md §5)

- Token GH luu tai `/root/.config/gh/hosts.yml`. KHONG tu `gh auth login` khi gap
  `authentication failed` — dung va bao Sep.
- Scope khuyen nghi: `repo`, `read:org`, `workflow`.
- Khong in token ra log, khong paste vao file workspace (ke ca `/tmp/`).
- Trang thai thuc te session 2026-07-21: token con live, `gh auth status` PASS, scope
  `gist, project, read:org, repo, workflow`. File mtime cu (~2024-03-14) chi la
  timestamp cap nhat lan cu, khong phai expiration.

### 0.5 Phan loai lenh (TOOLS.md, rut gon tu #253)

| Nhom | Vi du | Can hoi Sep? |
|------|------|--------------|
| Read-only | `cat/ls/grep/diff/`, `git status/log/diff`, `php -l`, `phpunit`, `gh pr view`, `curl GET` | KHONG |
| Ghi local | `mkdir/cp/mv` trong workspace, `git add/commit`, `git push origin <feature>`, `gh pr create/edit`, `composer dump-autoload`, `php artisan config:clear` | KHONG |
| Cấm | `git push origin main` | KHONG |
| Ghi can hoi | `gh pr merge/close`, `git reset --hard`, force push, `rm -rf` ngoai workspace, network ngoai GH | CO |

---

## 1. PRs merged (timeline tang dan)

### 1.1 PR #244 — Task 357 Livewire input components SP wrappers (2026-07-11)

- Squash: `aa6c8c8fc`, +930/-263, 12 files.
- Pattern chuan hoa 4 component (InputKhachhang, InputTaikhoan, InputIndmvt, InputIndmkho):
  + Preload kho tu SP (boot/render), pass reduced payload xuong view.
  + Blade search bang Alpine local JS.
  + Bo `wire:model` khi go, sync Livewire qua `$wire.set()` khi chon item / Enter / Tab.
  + Normalize VN (NFD + combining marks + `d/đ` + lowercase + collapse space).
- `CatalogService::glDmTks()` cache key doi tu `maCty|pTk|pStruct` -> `maCty|pStruct`.
- Deferred: browser E2E cho CA4 / ARRptBCCN01 / INRptCD02; InputDonVi con dung Eloquent.

### 1.2 PR #246 — Task 358 slug suffix compact (2026-07-13)

- `SimbaMenuRouteMetadata::routeNameFor()` doi hau to slug trung ten thanh `menuIdSuffix()`
  (noi cac ky tu cua menuid, khong them `-`).
- Vi du: SysMenu `menuid=10.30.23, code_name=ARRptBCCN01` ->
  routeName `po.rpt.arrptbccn01103023`.
- URL moi: `http://portal.diepxuan.corp/simba/po/rpt/arrptbccn01103023`.
- Unit test `testRouteNameSuffixAppendsCompactMenuId` pin behavior; phpunit
  `SimbaMenuRouteMetadataTest` 9 tests / 20 assertions pass.
- Squash commit goc: `8cdda4298`. PR #246 da xoa branch sau merge.

### 1.3 PR #247 — Task 359 AP ARRptBCCN01 SL (2026-07-17)

- Report "So chi tiet cong no mot nha cung cap - co so luong" (menuid 10.30.23,
  SP `asARRptBCCN01SL`, report ARBCCN012.rpt).
- DLL goc ARRptBCCN01.dll chia se form frmARRptBCCN01 giua AR (06.30.14/10.30.11) va
  AP (10.30.23); wrapper SP chi normalize 6 tham so (ma_cty/Ngay1/Ngay2/Tk/ma_kh/ma_nt)
  va nhan alias `pMa_*`/`pCompanyID`.
- Livewire `Po\Rpt\Arrptbccn01Sl` 555 dong, view `po/rpt/arrptbccn01sl.blade.php`,
  route `po.rpt.arrptbccn01103023` (slug compact theo task 358).
- Foreign currency precision: 4 decimals cho gia/tien/ps_no/ps_co khi `pMa_nt != VND`;
  0 decimals cho VND/empty. Token Simba `#ARRptBCCN_DDK/TPS/DCK` dich sang tieng Viet.
- Tests: AsARRptBCCN01SLTest 4/10, Arrptbccn01SlTest 11/34, SourceRouteCoverageTest 8/201 pass.
- Squash: 12c1ae27d. File task 359 move sang `docs/tasks/phase 1/`.

### 1.4 PR #248 — DESIGN.md bootstrap + audit rewrite (2026-07-17)

- Tao `docs/DESIGN.md` (241 dong, Markdown-only) — design system Portal theo
  Google Labs `design.md` spec.
- Cau truc 7 sections: Overview / Colors / Typography / Layout / Elevation / Shapes /
  Components + Do's & Don'ts.
- Phan 2 audit rewrite: phat hien thong tin ban dau khong khop codebase that, sua:
  + Layout that te (max-w-7xl + bg-gray-100, KHONG 1200px / bg-gray-50).
  + Palette bo sung: info (indigo) cho banner success Jetstream, yellow-200 cho
    warning hover, text-*-800 cho badge (khong *-700).
  + 5 component pattern: button-loading, table wrapper, input readonly,
    presentationColumns, wire:confirm.
  + 6 spacing / 8 typography / 4 shadow token khop Tailwind class that te.
  + Do/Don't 14 muc cu the cho Livewire/Alpine.
  + Bo class khong dung (letter-spacing -0.01em, font-scale viewport, shadow inner,
    spacing.xxl 48px co dinh).
- File giam tu 317 dong xuong 241 dong (-24%).
- Chuyen `DEVELOPMENT.md` tu root sang `docs/`. Xoa `docs/GITHUB_PROJECTS.md`.
- Cap nhat ref DESIGN.md trong README, docs/README, AGENTS.md (boot + guardrail),
  AI_AGENT_GUIDE.md.
- Squash: 5e922d73f.

### 1.5 PR #250 — Merge PR guardrail (2026-07-17)

- Bai hoc: agent dung `git merge --squash` local + `gh pr close` thay vi `gh pr merge`
  => PR state = CLOSED, mat attribution contributor.
- Sua 4 file: AGENTS.md §5.1 (guardrail chi tiet), §5.2 (khi nao dung `git merge` local),
  §6 step 7a (them merge step), AI_AGENT_GUIDE.md §2/§9.
- Commit cu `d9a068fae` bi revert (`1d1054f43`) vi commit thang len main, re-do tren
  branch `task/249-docs-merge-pr-guardrail` + PR #250.
- Squash: 1f1777c80. PR state = MERGED verified qua `gh pr view --json state`.

### 1.6 PR #253 — TOOLS.md phan nhom lenh theo quyen (2026-07-17)

- Bai hoc: em hoi approved qua nhieu cho lenh don gian (grep/cat/ls/find/...) gay
  phien. Sep yeu cau phan biet ro 3 nhom lenh.
- AGENTS.md boot sequence them buoc 3 doc TOOLS.md (sau USER.md, truoc memory/) —
  step DESIGN.md doi tu 6 thanh 7.
- TOOLS.md "Sandbox & Escalation" ghi 3 nhom lenh (Read-only / Ghi local / Can hoi).
- Quy tac moi khi lenh fail: DUNG, khong retry bang flag, bao Sep, xin approval
  chay lai voi `require_escalated` + justification.
- Squash: 683fc3626.

### 1.7 PR #257 — Codex CLI escalation syntax + InputHttt refactor (2026-07-21)

- Squash: 368f87600. Gop 2 commit:
  + `c6407a461` refactor(catalog): sync InputHttt convention + HasKsdFilter trait
    + reset HTTT (PO3). Trait `Concerns/HasKsdFilter` loc ksd chung; InputHttt
    doi tu event-only sang `#[Modelable]` pattern, dong bo voi Chiphi/Ngoaite;
    Povchpo3Edit reset pMa_httt/pTk_pt/pTk_thue khi clear NCC + flash warning
    khi `asSIGetDMHTTT` empty; docs/tasks/069 tick [x] Phase E/F.
  + `4dfbd0879` docs(tools): Codex CLI escalation syntax + 4 phuong an A/B/C/D +
    token hygiene. Tham chieu 9router se xoa o PR #260 (cleanup MEMORY.md
    cung TOOLS.md xoa §6 tuong ung).
- mergeCommit.oid = 368f8760006c7e2b9aa75029cb357ec6a4307745.

### 1.8 PR #258 — Polish 6 diem TOOLS.md + fix §4 (2026-07-21)

- Squash: cae6ae5e0. Gop 4 commit:
  + `d26746610` polish 6 diem cu §TOOLS.md (a-f: overlap justification, bwrap runtime,
    gh auth message, plain text rule, git push example).
  + `61f0958fa` MEMORY.md record PR #257.
  + `a64eef296` §4 phan biet `gh auth status` (local) vs `gh api` (network).
  + `05cd36a6f` MEMORY.md record §4 fix.

### 1.9 PR #284 — SO3/PO3 lookup seed ban dau khi mo form sua (2026-08-24)

- Squash: `09f375279`, 16 files, +248/−21.
- Root cause: Livewire v3 chi seed prop `#[Modelable]` tu parent o cac request
  ke tiep (`SupportWireModelingNestedComponents::hydrate` qua memo `bindings`);
  lan render dau SSR khong seed -> TK phai thu/thue/CK doanh so, Ma VT/Ma kho
  grid chi tiet, va HTTT/Ngoai te PO3 deu hien trong.
- Fix: them prop `$value` (SSR-only seed, convention nhu InputKhachhang) vao
  `InputTaikhoan`, `InputIndmvt`, `InputIndmkho`; blade dung `@js($pTk ?: $value)`;
  `render()` dong bo `$value` theo lua chon hien tai. View truyen `:value` tuong ung.
- `Sovchso3Edit::loadInvoice()` bo sung `pGh_no` lay tu danh muc khach hang
  (theo `simba-docs/asia/so/vouchers/SO3.md` — gh_no la field hien thi qua
  GetKhInfo, khong luu tren dong PH).
- Verify live `001wSO30000000633055`: seed `KL/Khach le`, `VND`, `111/Tien mat`,
  TK `131/33311/5211`, 17 dong VT+KHO; `pDu13=-76414197`.

### 1.10 PR #285 — Chuan hoa layout form voucher SO3/PO3 + zero-gap grid (2026-10-01)

- Squash: `1d8cdaf58`.
- P1: PO3 `input-khachhang` thieu `:value` (cung loi seed nhu #284); grid chi tiet
  thieu `overflow-x-auto` -> bang tran vo card man hep.
- P2: `x-nav-tabs` chi render spinner o che do data-driven (`:tabs`), slot-mode
  het icon loading treo (anh huong 11 cho dung); SO3 bo tab bar 1-tab -> heading
  section; nhip label khoi thanh toan ve 3/9; `input-khachhang` `py-2` -> `py-1.5`;
  PO3 `font-bold` -> `font-semibold`.
- Zero-gap: td `px-1 py-1` -> `p-0 align-middle`, input `w-full rounded-none`,
  `[&_div_input]:text-xs` de dong nhat chieu cao field (lookup 34px vs thuong
  26px truoc do).
- `docs/DESIGN.md` them tieu chuan: tab >= 2 tab that, wrapper overflow, nhip
  label 3/9, lookup seed SSR, field display-only tu danh muc.

### 1.11 PR #286 — Grid autofit thanh JS module dung chung (2026-10-18)

- Squash: `1b83c5982`.
- Van de sau #285: logic fit cot nhung inline `<script>` trong ca 3 partial
  (`_grid-chitiet` SO3/PO3, `_grid-chiphi` PO3) -> lap code, phu thuoc `@once`
  (khong dam bao khi Livewire render lai); ban inline con dang ky listener
  `resize` trung 2 lan.
- Fix: chuyen sang `window.PortalGridAutofit` trong `resources/js/app.js` (cung
  convention `window.PortalSearch`), nap qua vite; partial chi con
  `class="js-autofit"` + `data-no-fit`.
- `docs/DESIGN.md`: them token grid autofit + muc Don't "khong nhung script
  autofit inline trong partial Blade".
- Verify: SO3 edit gap ngang 0, `inputHeights [26]`, go `1234567.8901` ->
  cot So luong 64 -> 108px, 0 page error; PO3 create 2 bang autofit, 0 inline script.

---

## 1b. Su co quy trinh: PR bi merge khi dang sua (2026-10-19)

- Dang sua tiep PR #285 (fix resize listener trung + tach JS ra module) thi phat
  hien PR da duoc merge tu truoc (`1d8cdaf58`, 2026-10-01); local dang o `main`
  voi thay doi chua commit.
- Xu ly dung: KHONG commit thang `main` (AGENTS.md §5) — tao branch moi
  `refactor/grid-autofit-js-module`, commit phan con lai, mo PR #286.
- **Quy tac moi:** truoc khi tiep tuc sua mot PR, chay
  `gh pr view <N> --json state` de chac chan con OPEN; neu da merge thi tao
  branch moi tu `main`, khong dung lai branch cu.

---

## 2. Tasks done (theo task ID, lien ket PR)

### Task 244 (PR #244) — Livewire input components theo SP wrappers

- Pattern chuan o muc 1.1. 4 component.

### Task 246 (PR #246) — slug suffix compact

- Pattern o muc 1.2.

### Task 247 (PR #247) — AP ARRptBCCN01 SL report

- Pattern o muc 1.3.

### Task 248 (PR #248) — DESIGN.md bootstrap + audit

- Pattern o muc 1.4. File design system thanh nguon su that cho moi view/component moi.

### Task 250 (PR #250) — Merge PR guardrail

- Pattern o muc 1.5.

### Task 253 (PR #253) — TOOLS.md phan nhom lenh

- Pattern o muc 1.6.

### Task 069 — POVchPO3 (PO3 hoa don mua hang)

- Status: DONE Phase A-F (qua cac PR #251 + #254 + #255).
- Squash commit cac PR lien quan:
  + #251 (`268d350a2`): InputHttt component + PO3 hoan chinh.
  + #254 (`2ea51ef13`): InputChiphi + InputNgoaite + redesign PO3 layout 2 cot.
  + #255 (`af30db3e6`): unit test (reflection-based) cho AsPOGetPO3/AsPOSavePO3/AsPODeletePO3.
- Convention dat: Po/Vch/Povchpo3{Edit}.php (khong dung Muahang/Hoadonmua* shell cu).
- Route: `po.vch.povchpo3` (khong suffix menuid).
- Docs: `docs/tasks/069-po-hoadon-mua-hang.md`.

---

## 3. Bai hoc ky thuat duc rut

### 3.1 Git/sandbox: `.git` read-only trong sandbox mac dinh

- Trieu chung: moi lenh `git add/commit/push` o session Codex mac dinh deu fail
  "Read-only file system" cho `.git/`.
- Giai phap: dung `sandbox_permissions: require_escalated` cho moi lenh git va
  gh. Justification tieng Viet, 1 dong, format chuan (xem §0.3).
- Bai hoc: KHONG tu "vy" sandbox bang flag. DUNG, bao Sep, xin approval.

### 3.2 gh CLI: local check vs network call

- `gh auth status` doc LOCAL `/root/.config/gh/hosts.yml`, KHONG hit network.
  PASS (Logged in + scopes) khong dam bao lenh network chay duoc.
- Lenh network (`gh pr view`, `gh pr create/merge`, `gh api`) hit `api.github.com`,
  fail khi `CODEX_SANDBOX_NETWORK_DISABLED=1` (DNS block).
- Test `gh api /octocat` truoc khi chay mutation de xac nhan route network.
- Bao Sep cu the loai failure (token vs network), khong bao chung "gh fail".

### 3.3 Commit nham len main: phat hien + khoi phuc

- Trieu chung: `git status -sb` hien `## main...origin/main [ahead N]`.
- Khoi phuc an toan (sau khi PR squash merge gom cung content):
  + Cherry-pick commit nham sang branch moi.
  + Push + mo PR rieng.
  + `git reset --hard origin/main` (can Sep duyet — lenh pha data local).
- Bai hoc: TAO BRANCH TRUOC commit (AGENTS.md §5). Working tree untracked file =
  chua commit -> o workdir branch moi.

### 3.4 Design system DESIGN.md la nguon su that

- Moi view/component moi phai doc `docs/DESIGN.md` truoc.
- Token dung: primary `bg-blue-600`, surface `bg-white border border-gray-200 shadow-sm
  rounded-lg`, text `text-sm font-medium` cho label, `text-xs` cho caption.
- Spelling: KHONG `letter-spacing` am, KHONG scale font theo viewport, KHONG
  palette don hue (purple/blue/sand/dark-blue/brown).

### 3.5 Input component convention

- Tat ca Input component autocomplete (Httt/Chiphi/Ngoaite/Khachhang/Taikhoan/Indmvt/
  Indmkho) dung:
  + `#[Modelable]` cho p parent bind qua `wire:model`.
  + Dispatch `{slug}-updated` khi user chon/xoa de parent auto-fill.
  + `updatedValue()` dong bo `search` khi value doi tu server (parent reset).
  + **Bat buoc them prop `$value` (SSR-only seed)** va parent truyen `:value` khi
    mo form sua. Ly do: Livewire v3 chi seed `#[Modelable]` o request thu 2 tro di
    (`SupportWireModelingNestedComponents::hydrate` qua memo `bindings`), lan SSR
    dau khong seed -> lookup hien trong. Xem PR #284.
- Filter `ksd` qua trait `Concerns/HasKsdFilter::isActiveRow()` (khong inline
  `(int) $ksd === 1`). Cho phep bool / int / string '1' / null.
- SP wrapper la nguon lay data, KHONG Eloquent (theo policy).

### 3.7 Tailwind + Chromium: 3 cai bay da gap (2026-10-19)

- **Arbitrary variant chua `>` bi content scanner bo qua.** Viet
  `[&_td>div>input]:text-xs` -> khong sinh CSS rule nao du build thanh cong.
  Dung descendant underscore: `[&_div_input]:text-xs`. Luon verify bang
  `grep rule public/build/assets/app-*.css`, dung tin class trong Blade.
- **Shorthand `getComputedStyle(el).font` co the tra chuoi RONG tren Chromium.**
  Canvas `measureText` se fallback font mac dinh (10px) -> do sai hoan toan.
  Ghep longhand: `${s.fontWeight} ${s.fontSize} ${s.fontFamily}`.
- **`Livewire.hook('commit')` khong fire on dinh; `MutationObserver` khong thay
  `input.value`** (property change khong tao mutation). Dung event `input`/`change`
  cho thao tac nguoi dung + polling 400ms so signature gia tri de bat thay doi do
  server tinh lai (o readonly, them/xoa dong). Khong phu thuoc API noi bo Livewire.

### 3.8 Grid bang chi tiet: zero-gap + autofit (2026-10-19)

- **Zero-gap:** cell `p-0 align-middle`, input `w-full rounded-none` de vien input
  tro thanh duong ke o. Phai dong nhat chieu cao field: lookup input thieu `text-xs`
  render 16px/24px (cao 34px) vs input thuong 26px -> td bi keo len 35px, input
  thuong noi giua, ho gap tren/duoi.
- **`table-auto` + `w-full` = cot chia gan deu** khi input khong con width co dinh.
  Fix: do noi dung bang canvas `measureText` (gom padding, border, spinner cua
  `number` input) roi set `style.width` tung cot; cot nut thao tac danh dau
  `data-no-fit` de lay width theo phan tu con.
- **Thoi diem fit phai sau morph cua Livewire** — fit trong luc morph se doc
  `tbody` tam rong va chi ra width cua header.
- Logic dung chung dat o `resources/js/app.js` (`window.PortalGridAutofit`),
  KHONG nhung inline `<script>` trong partial Blade.

### 3.6 KSD semantics — quy uoc bat buoc (2026-08-02)

- `ksd = 1` nghia la **khong su dung / khoa su dung** (disabled).
- `ksd = 0` nghia la **dang su dung** (active).
- Loc active: `ksd = 0`; `ksd = 1` loai tru.
- Checkbox `KSD` checked = khoa su dung.
- Khong hoi lai, khong doi thanh `ksd = 1` la active.
- Nguon: `simba-docs/asia/ar/vouchers/ARDMKH.md` (`chkKsd`, `Khoa su dung`), `simba-docs/data/...` va chi dan Sep 2026-08-02.

### 3.7 ARDMKH save conventions (2026-08-02)

- `asARInsDMKH` / `asARUpdDMKH` bat buoc co output `pRet`; wrapper phai khai bao
  `'pRet' => ['type' => 'INT', 'output' => true]` va kiem tra `pRet != 0`.
- KHONG hardcode `pIsnv=1` cho CA form; phai luu theo checkbox `isKh/isNcc/isNv`.
- Form save canh bao loi phai `report($e)` de session sau doc duoc log.
- `ArDmKh` co nhieu cot `NOT NULL` voi default: string `''`, decimal `0`. Payload `asARInsDMKH`/`asARUpdDMKH` phai chuyen null thanh `''`/`0`, khong gui `NULL` (loi dien hinh: `ma_ngh` null).

### 3.8 ARDMKH dictionary canon (2026-08-02)

- SO list dung `So\Dict\Ardmkh` + view `so/dict/ardmkh.blade.php`, KHONG dung `Banhang\Khachhang`.
- PO: `Po\Dict\Ardmkh`; SO: `So\Dict\Ardmkh`; form SO: `So\Dict\ArdmkhForm`.

### 3.9 TOOLS.md/AGENTS.md updates — pattern pho bien

- Moi PR co docs/workflow deu record vao MEMORY.md (1 entry `DONE - merged`,
  format nhat quan: squash commit, branch da xoa, bai hoc ky thuat, PR state).
- Pre-merge cho PR docs-only trong repo `diepxuan/portal`:
  + Repo khong trigger CI cho PR docs-only (workflow `module.yml` chi `push to main`,
    `pull-requests.yml` chi job "uneditable").
  + Chi can verify `mergeable == MERGEABLE` + `mergeStateStatus CLEAN`. KHONG can
    `statusCheckRollup` cho docs PR.

---

## 4. Domain knowledge (Portal / Simba)

### 4.1 Simba-docs mount (2026-05-05)

- Chua toan bo tai lieu SimbaSql .NET: 10 module ERP, 338 decompiled DLLs, SPs,
  system tables.
- Read-only — nguon su that ve logic nghiep vu Simba.
- Huong dan chi tiet: `docs/SIMBA-DOCS.md`.
- Identity files can cap nhat khi mount doi: SOUL.md, IDENTITY.md, AGENTS.md, TOOLS.md.

### 4.2 SimbaMenuRouteMetadata — route compact + slug

- Helper `SimbaMenuRouteMetadata::routeNameFor()` sinh route name theo
  `{module}.{kind}.{slug}` (vd `po.vch.povchpo3`).
- Chi append menuid suffix khi slug trung ten (qua `menuIdSuffix()`).
- Moi SLUG compact `po.rpt.arrptbccn01103023` (noi cac ky tu, khong them `-`).
- Source: `diepxuan/laravel-catalog/src/Services/SimbaMenuRouteMetadata.php`.

### 4.3 Pattern SP wrappers priority over Eloquent

- Policy: uu tien Stored Procedure cho data SimbaERP, Eloquent la fallback.
- Eloquent chi dung khi SP chua co hoac khi can prototype nhanh.
- Tags SP source tu `simba-docs/`: data/sysDAOInfo.md + procedures/<group>/procedures.md.

### 4.4 Pages/form Portal thuc te (tham khao DESIGN.md + tasks 008/117/358/359)

- Form filter 3-col grid: `grid grid-cols-3 items-center gap-4` + label
  `text-right text-sm text-gray-700` + control `col-span-2`.
- Stack form: `space-y-3` / `space-y-4` (khong tu them margin-bottom).
- Table wrapper: `<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">`
  + `<table class="w-full text-sm">` + `<thead class="bg-gray-50">` + row `hover:bg-sky-50`.
- Click action chinh: `wire:click="submit"` wrap trong `<x-button-loading>`.
- Destructive row-level: `wire:confirm="Bạn có chắc chắn muốn xóa {ma_kh}?"`.
- KHONG bind `wire:model` cho field display-only — chi render `{{ $value }}` readonly.
- Tao `$presentationColumns()` trong component de quyet dinh cot hien thi.

---

## 5. Backlog / Open questions

### 5.1 Cleanup local branch stuck do `.git` read-only — DONE 2026-07-22

- Workspace session 2026-07-22: `permission_profile: disabled`, `.git` writable.
- Cleanup: `git branch -D task/257- task/258- task/259-` + `git remote prune origin`
  (7 remote refs pruned). Working tree clean, local main = origin/main.
- Lesson: neu gap `Read-only file system` o session khac, KHONG tu escalate; bao
  Sep hoac doi khi filesystem writable.

### 5.2 Tasks CRUD khach hang (2026-05-05, chua merge)

- Task 001 (AR - Danh muc khach hang): HOAN THANH da xac nhan.
- Task 38 (Ban hang CRUD khach hang): OPEN, danh sach tien do chua lam.
- Task 002 (Nhom khach hang), Task 003 (Phan loai khach hang): rang buoc
  "khong sua/xoa khi da su dung", chua co PR.

### 5.3 Hoan thanh `docs/tasks/` audit (2026-05-04)

- Da tao 298 task files trong `docs/tasks/`, ti le 99.4% (336/338 DLLs).
- Co the da co task moi them sau audit nay (task 360-369 split tu 181-196
  da thay o commit goc, xem PR #256).
- Con lai: 2 DLLs chua co task (ty le 0.6%) + 1-2 file rename (049 -> 340,
  051 -> 341) theo note trong MEMORY.md cu.

---

## Phu luc A: Token/chu ky commit agent

- Author: Bột <bot@diepxuan.corp>
- Tool sandbox tại thời điểm đó: Codex CLI 0.142.0 + gateway agent cũ (port 18789); runtime hiện tại DSH.
- Git remote: `git@github.com:diepxuan/portal.git`
- Token gh luu tai `/root/.config/gh/hosts.yml`, scope hien tai (2026-07-21):
  `gist, project, read:org, repo, workflow`.

## 2026-07-23: PR #260 + #261 + #262 merged - cleanup stash 5/5 (DONE)

- **PR #260** squash `77f4b5e57` docs: refactor AI_AGENT_GUIDE (204 dong, 10 sections
  co to chuc) + cleanup MEMORY/TOOLS (xoa 9router protocol port, vi du lieu Portal).
- **PR #261** squash `068e81b4f` docs(tasks): doi task ID 362 -> 370 cho
  SO/ARBCCN01SL (trung SMUserInfo). File 362 -> 370, index summary SO 47 -> 48,
  Tong 324 -> 325.
- **PR #262** squash `cf68f4329` docs(tasks): refactor phase 1 task docs.
  Apply stash@{0} (skip file untracked 362-so da xu ly o #261, chi lay 3 file
  modify). Rewrite `phase 1/008-...` 301 -> 151 dong (phase 1 style co dau).
  Update `_index.md` summary theo PR #256 + #261 (Tong 334).
- **Workspace session 2026-07-22/23**: filesystem writable (`permission_profile:
  disabled`), `.git` KHONG con read-only. Cleanup local branches stuck va prune
  remote refs OK.
- **5 stash dropped** (audit xong, an toan, vi cac thay doi da duoc ap dung qua
  cac PR khac):
  + stash@{0} wip-260-session-cu-task-folder-refactor: da len PR #262.
  + stash@{1} WIP-input-indmnhvt-and-docs-other-session-2026-07-11: file
    InputIndmnhvt/blade, task 357 da co trong HEAD (qua PR #256/#167 task 357
    livewire input components merge).
  + stash@{2} WIP: docs/DEVELOPMENT.md rename: da duoc ap dung (docs/DEVELOPMENT.md
    hien co, procedures/CA da xoa).
  + stash@{3} temp-simba-route-refactor: routes/web.php + SimbaMenuTargetResolver
    da duoc refactor qua cac PR #198/#205/#206/#214.
  + stash@{4} keep-local-core-composer: discard (autoload-dev bi xoa khoi HEAD).
- Lesson moi: LUON check noi dung stash truoc khi drop (audit +1 commit
  cho moi stash). Drop la IRREVERSIBLE (git stash pop/apply moi co the phuc
  hoi, stash drop thi KHONG).

## 2026-07-25/26: Task 372 — fix deterministic route suffix (PR #266 OPEN)

- **PR #266** head: `fix/372-simba-menu-route-suffix-deterministic`. Base: main.
  Squash local: `037c8495e`. Branch pushed; PR opened at
  https://github.com/diepxuan/portal/pull/266 (state OPEN, mergeable MERGEABLE,
  CI module workflow IN_PROGRESS 13 modules as of writing).
- **Root cause:** `SimbaMenuRouteMetadata::routeNameFor()` cũ quyết định gắn
  `menuIdSuffix(menuuid)` dựa trên base name đã có trong `$existing` hay chưa —
  stateful theo thứ tự insert. PO 10.30.11 vào trước (vì `stt=244` tie,
  fallback menuid sort) → giữ `po.rpt.arrptbccn01` không suffix, không khớp
  route đã đăng ký `po.rpt.arrptbccn01103011` ở `routes/web.php:247`.
- **Fix:** 2-pass deterministic trong `routes()`. Pass 1 đếm group size; pass 2
  build route map. Group >= 2 menu cùng `(module, kind, slug)` → TẤT CẢ đều
  `base + menuIdSuffix(menuuid)`. Group = 1 → giữ base. Tách `baseRouteName()`
  helper; xoá `routeNameFor()` cũ.
- **Backward-compat SO:** thêm `so.rpt.arrptbccn01063014` alias cùng
  `Arrptbccn01` component, giữ `so/rpt/arrptbccn01` cũ. User truy cập URL
  cũ vẫn hoạt động.
- **Tests:**
  + `SimbaMenuRouteMetadataTest` 11/11 pass (24 assertions), thêm 2 test mới
    (deterministic order + single-group keeps base).
  + `SourceRouteCoverageTest` 18/18 pass, loại trừ 1 test baseline fail
    (`testShellSourceRoutesAreNotRegisteredAsConcreteComponentRoutes` —
    `povchpo3` đã đăng ký concrete từ PR #251).
  + `SimbaErpMenusViewTest` 1/1 pass.
  + `php artisan route:list --name=arrptbccn`: 5 routes.
- **Bài học:**
  + Stateful route naming theo iteration order → bug ẩn khi test input luôn
    đúng thứ tự làm menu đầu rơi vào base. Test mới `...Deterministic...
    RegardlessOfInputOrder` chạy cả 2 hướng, assert SET equality (sort trước
    khi compare) để bắt order-dependent bugs.
  + Approval policy `Never` không cho gọi `require_escalated` — phải chạy
    trực tiếp các lệnh ghi local (không cần flag), chỉ push/PR/network mới
    cần Sếp duyệt riêng (quy tắc cũ; hiện PR tự động theo AGENTS.md §3). Trong session này push + gh đều chạy OK, không
    bị sandbox block (filesystem writable).

## 2026-08-08: PR #276 merged - phase 1 tasks docs (DONE)

- **PR #276** squash `4ae79c924` docs(tasks): chuyen task 201/373/374/375 sang phase 1.
- Move 4 file (khong sua noi dung) sang `docs/tasks/phase 1/`:
  + `201-so-bang-ke-chung-tu-ban-hang-01.md`
  + `373-po-ardmkh-nha-cung-cap.md`
  + `374-so-ardmkh-khach-hang-crud.md`
  + `375-ca-ardmkh-nhan-vien.md`
- `_index.md` tong quan: CA `14 → 13`, PO `20 → 19`, SO `48 → 46`, Tong `337 → 333`.
- `phase 1/_index.md` them 4 task moi (9 task tong phase 1).
- Merge flow dung AGENTS.md §5.1: `gh pr merge 276 --repo diepxuan/portal --squash --delete-branch`
  → state MERGED, mergeCommit `4ae79c92422a0acaad987e5cb95dca278cebaea6`,
  mergedAt `2026-08-07T23:38:39Z`.
- Local cleanup: `git fetch --prune` xoa 6 remote refs cu (fix/ardmkh-ga-foundation,
  fix/ca-ardmkh-nhanvien, fix/so-ardmkh-khachhang*, task/373-split-356-po-ardmkh,
  task/phase1-201-373-374-375), `git branch -D task/phase1-...` sau khi main ff.
- Lesson: PR docs-only merge xong, branch local co the KHONG fully-merged
  (do squash remote != head local cu) — dung `-D` thay `-d`. Van an toan
  vi squash content da nam tren main.
