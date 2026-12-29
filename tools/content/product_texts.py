"""Short Skywave texts for every product: summary, 3 plain-language benefits, who it is for.
Writes app/data/products/content.json (one small file). Facts come from the manufacturer
descriptions in docs/plan/raw/<brand>/MODELS.md; no prices, no figures that are not there.
Run: python3 tools/content/product_texts.py
"""
import json, pathlib

# Plain-language value for a non-technical buyer (e.g. a CFO): what it does for the business,
# not the technical term. Facts from the manufacturer datasheets (pdftotext), 18 Dec 2026.
CABLE = "Saves cabling: the computer plugs into the phone, so one network point serves both"
NOISE = "Cuts out background noise, so customers hear your staff, not the office"
HEADSET = "Works with a wireless headset, so staff can talk hands-free and move around"
LINES2 = "Take a second call while on the first: hold one caller, answer the other"
LINES4 = "One person can juggle several calls: hold, transfer and switch without dropping anyone"
WIFI = "Connects by Wi-Fi: put a desk anywhere, no new network cable needed"
BT = "Pairs with a mobile phone or Bluetooth headset"
KEYS = "One-touch buttons to call or transfer to colleagues, and see who is busy before you transfer"
MANAGE = "Set up and updated remotely by us, so no technician visit per desk"
TILT = "Screen tilts to a comfortable angle: easier on long days"
KEEP_ANALOG = "Keep the analog phones and fax machines you already own: no need to replace them"
CHEAP_MOBILE = "Calls to mobile numbers go out over a SIM: often cheaper than a landline"
BACKUP = "A backup route: if the landline or internet line goes down, calls still go out"
PBX_SAVE = "Free calls between offices and staff, wherever they are"
PBX_APP = "Staff take office calls on their mobile with the app, in or out of the office"
PBX_HOURS = "Answers out of hours with a menu and voicemail, so no customer call is lost"
CC_REPORT = "Queues and reports show how many calls were answered, missed and how fast"
RECORD = "Records calls for training, quality checks and disputes"

T = {
 # ---- Yealink desk phones ----
 "yealink-t30p": ("A low-cost, no-fuss desk phone for staff who make simple calls.",
   ["Easy to use: no training needed", NOISE, CABLE], "reception, shop floors and staff with light call volumes"),
 "yealink-t31p": ("A low-cost desk phone with a clear screen and two lines.",
   [LINES2, NOISE, HEADSET], "general office staff"),
 "yealink-t31g": ("A low-cost desk phone that keeps the computer on the desk at full network speed.",
   ["The computer plugs into the phone and keeps its full internet speed", LINES2, NOISE], "offices with fast networks"),
 "yealink-t31w": ("A low-cost desk phone that works on Wi-Fi: no cable to the desk.",
   [WIFI, LINES2, NOISE], "desks where running a cable is hard or costly"),
 "yealink-t33g": ("An affordable colour-screen phone for staff who handle several calls at once.",
   [LINES4, "Hold a 5-way conference call straight from the phone", "Colour screen that is easy to read"], "busy staff and small teams"),
 "yealink-t34w": ("An affordable colour-screen phone on Wi-Fi, for several calls at once.",
   [WIFI, LINES4, "Plug in a headset by USB for hands-free calls"], "flexible desks and new offices"),
 "yealink-t42u": ("A dependable office phone with buttons to reach colleagues in one touch.",
   [KEYS, "Works with Wi-Fi or Bluetooth adapters when you need them", "Records calls to a USB stick when needed"], "office staff with regular call volumes"),
 "yealink-t43u": ("An office phone for busy desks, with up to 21 one-touch buttons.",
   [KEYS, "Add side panels with up to 180 more buttons for a receptionist", "Records calls to a USB stick when needed"], "receptionists and busy desks"),
 "yealink-t44u": ("A colour-screen office phone that grows into a full reception console.",
   [KEYS, "Add side panels with up to 180 more buttons", "Colour screen that is easy to read"], "receptionists and team leads"),
 "yealink-t44w": ("A colour-screen office phone with Wi-Fi and Bluetooth built in.",
   [WIFI, BT, KEYS], "staff who need flexibility at their desk"),
 "yealink-t46u": ("A colour-screen phone for managers and receptionists who handle many calls.",
   ["Up to 27 one-touch buttons for colleagues and departments", "Large 4.3\" colour screen", "Plug in a headset or Wi-Fi/Bluetooth adapter by USB"], "managers and receptionists"),
 "yealink-t53w": ("A premium phone that blocks office noise, with Wi-Fi and Bluetooth.",
   ["Acoustic Shield blocks nearby voices: callers hear only you", TILT, BT], "busy professionals in open offices"),
 "yealink-t54w": ("A premium colour-screen phone that blocks office noise.",
   ["Acoustic Shield blocks nearby voices: callers hear only you", TILT, BT], "executives and busy professionals"),
 "yealink-t57w": ("A premium phone with a 7\" touch screen that works like a smartphone.",
   ["Touch screen: as easy to use as a smartphone", "Acoustic Shield blocks nearby voices: callers hear only you", BT], "executives and team leads"),
 "yealink-t74u": ("A versatile business phone for executives and professionals.",
   [NOISE, HEADSET, MANAGE], "executives and professionals"),
 "yealink-t88w": ("A smart business phone with a touch screen for professionals.",
   ["Touch screen: as easy to use as a smartphone", BT, MANAGE], "executives and professionals"),
 # ---- Yealink cordless and conference ----
 "yealink-w73p": ("A cordless office phone: staff answer calls anywhere in the building.",
   ["Up to 35 hours of talk time on one charge", "Never miss a call when away from the desk", NOISE], "staff on the move: shops, hotels, clinics"),
 "yealink-w79p": ("A tough cordless phone system for dusty, wet or noisy workplaces.",
   ["Waterproof, dustproof handsets (IP67) that survive drops", "Up to 10 handsets and 20 calls at once on one base", "10 minutes on charge gives 2 hours of talk"], "factories, warehouses, mines and farms"),
 "yealink-cp925": ("A conference phone so everyone in a small or medium room is heard clearly.",
   ["Remote people hear everyone in the room, not just whoever sits closest", "Connect a laptop or mobile by Bluetooth to join online meetings", "Simple touch screen: start a meeting in seconds"], "small and medium meeting rooms"),
 "yealink-cp965": ("A flagship conference phone for boardrooms and large meeting rooms.",
   ["Picks up voices across a large table", "Connect a laptop or mobile by Bluetooth to join online meetings", "Simple 5\" touch screen"], "boardrooms and large meeting rooms"),
 # ---- Yeastar PBX ----
 "yeastar-p520": ("Your company phone system in one box, for up to 20 staff.",
   [PBX_APP, PBX_HOURS, PBX_SAVE], "small offices and branches"),
 "yeastar-p550": ("Your company phone system in one box, for up to 50 staff.",
   [PBX_APP, PBX_HOURS, CC_REPORT], "growing small businesses"),
 "yeastar-p560": ("Your company phone system for 100 staff, growing to 200.",
   [PBX_APP, CC_REPORT, "Calls, video meetings and chat (WhatsApp, Facebook) in one place"], "mid-sized businesses"),
 "yeastar-p570": ("Your company phone system for 300 staff, growing to 500.",
   [PBX_APP, CC_REPORT, "Calls, video meetings and chat (WhatsApp, Facebook) in one place"], "large offices and multi-site companies"),
 "yeastar-s20": ("A small phone system that mixes landlines, internet calls and SIM cards.",
   [RECORD, BACKUP, PBX_HOURS], "small offices up to 20 staff"),
 "yeastar-s50": ("A compact phone system for up to 50 staff, with landlines, SIM and internet calls.",
   [RECORD, BACKUP, PBX_HOURS], "small businesses up to 50 staff"),
 "yeastar-s412": ("A phone system that keeps your analog phones while moving to modern calling.",
   [KEEP_ANALOG, RECORD, PBX_HOURS], "small businesses moving from an old switchboard"),
 # ---- Yeastar gateways ----
 "yeastar-ta400": ("Lets up to 4 existing analog phones or fax machines work on a modern phone system.",
   [KEEP_ANALOG, "Fax keeps working reliably", "Small box, no rewiring"], "small offices with older phones"),
 "yeastar-ta1600": ("Lets up to 16 existing analog phones work on a modern phone system.",
   [KEEP_ANALOG, "Fax keeps working reliably", "One box for a whole floor"], "offices and hotels with many analog phones"),
 "yeastar-ta2400": ("Lets up to 24 existing analog phones work on a modern phone system.",
   [KEEP_ANALOG, "Fax keeps working reliably", "One box for a large site"], "hotels, schools and large sites"),
 "yeastar-ta810": ("Brings your existing landlines into a modern phone system.",
   ["Keep your current landline numbers", "Customers still reach you on the number they know", BACKUP], "businesses keeping their landlines"),
 "yeastar-tg200": ("Turns 2 mobile SIM cards into phone lines for your office.",
   [CHEAP_MOBILE, BACKUP, "Send SMS from the system"], "small offices"),
 "yeastar-tg400": ("Turns 4 mobile SIM cards into phone lines for your office.",
   [CHEAP_MOBILE, BACKUP, "Send bulk SMS from the system"], "medium offices"),
 "yeastar-tg1600": ("Turns up to 16 mobile SIM cards into phone lines for busy teams.",
   [CHEAP_MOBILE, "Many outgoing calls at once for sales and call centres", "Send bulk SMS from the system"], "call centres and large offices"),
 "yeastar-te200": ("Connects a digital (E1) phone line with up to 60 calls at once to a modern system.",
   ["Keep your existing digital lines and numbers", "Up to 60 calls at the same time", "Spread calls between the old line and cheaper internet calling"], "larger businesses with E1 lines"),
 "yeastar-tb400": ("Connects ISDN phone lines to a modern phone system.",
   ["Keep your ISDN lines and numbers", "Up to 8 calls at the same time", "Small box, no rewiring"], "businesses with ISDN lines"),
 # ---- Grandstream ----
 "grandstream-ucm6300": ("A phone and meetings system that scales up to 3,000 staff.",
   ["Calls, video meetings and chat in one free app for desktop and mobile", "Up to 450 calls at the same time", PBX_HOURS], "growing and large businesses"),
 "grandstream-ucm6300-audio": ("A phone system for up to 1,500 staff, focused on reliable voice.",
   ["Free app for desktop and mobile calls", "A standby unit can take over if one fails", "Analog ports keep working in a power cut"], "businesses that mainly need voice"),
 "grandstream-grp2603p": ("A low-cost, sturdy desk phone that is quick to roll out to many desks.",
   [NOISE, MANAGE, "Hold a 5-way conference call from the phone"], "large roll-outs and general staff"),
 "grandstream-grp2614": ("A professional desk phone with Wi-Fi and Bluetooth built in.",
   [WIFI, BT, "40 one-touch buttons for colleagues and departments"], "office staff and team leads"),
 "grandstream-grp2616": ("A high-end desk phone with a large colour screen for busy users.",
   [LINES4, "Large 4.3\" colour screen plus a second screen for buttons", MANAGE], "team leads and busy users"),
 "grandstream-gxp1630": ("A simple, budget desk phone for everyday calling.",
   ["8 one-touch buttons to reach colleagues", "Hold a 4-way conference call from the phone", CABLE], "general staff"),
 "grandstream-gxp2170": ("A high-end phone for people who are on calls all day.",
   ["Add side panels for up to 160 one-touch contacts", BT, CABLE], "receptionists and busy users"),
 "grandstream-gxv3480": ("A video phone for the desk: face-to-face calls and online meetings.",
   ["Video calls and online meetings from the desk", "Large 8\" touch screen", WIFI], "managers and remote teams"),
 "grandstream-dp750": ("A cordless phone base: staff move around and keep talking.",
   ["Range up to 50 m indoors and 300 m outdoors", "Up to 5 handsets and 5 calls at once", "Never miss a call when away from the desk"], "small offices, shops and farms"),
 "grandstream-wp826": ("A cordless Wi-Fi phone for staff who never sit at a desk.",
   ["12 hours of talk time on one charge", "Works anywhere your Wi-Fi reaches", "Hold a 5-way conference call from the handset"], "retail, logistics, healthcare and security"),
 "grandstream-gac2570": ("A conference phone that hears everyone in the meeting room.",
   ["Picks up voices up to 5 m away", "Add 2 wireless microphones for big rooms", "Natural conversation: both sides can talk at once"], "meeting rooms and boardrooms"),
 "grandstream-gvc3220": ("A video meeting system for the boardroom.",
   ["Joins meetings on most video platforms", "Teams in different towns meet face to face", "Saves travel time and cost"], "boardrooms and multi-site teams"),
 "grandstream-gxw4200": ("Lets 16 to 48 existing analog phones work on a modern phone system.",
   [KEEP_ANALOG, "Fax keeps working reliably", "One box for a whole building"], "hotels, schools and large sites"),
 "grandstream-ht812v2": ("A small adapter that connects 2 analog phones or a fax to modern calling.",
   [KEEP_ANALOG, "Fax keeps working reliably", "Low cost, fits anywhere"], "small offices and home workers"),
 "grandstream-guv3000": ("Headsets that block background noise for clear calls from a computer.",
   ["Noise-cancelling microphone: callers hear only the agent", "Works with Teams, Zoom and other apps", "Plug in by USB: no setup"], "call centre agents and remote workers"),
 # ---- Sangoma ----
 "sangoma-pbxact-25": ("Your company phone system in one box, for up to 25 staff.",
   [PBX_HOURS, CC_REPORT, "Can switch to a standby system automatically if it fails"], "small businesses"),
 "sangoma-pbxact-100": ("Your company phone system in one box, for up to 100 staff.",
   [PBX_HOURS, CC_REPORT, "Can switch to a standby system automatically if it fails"], "mid-sized businesses and branches"),
 "sangoma-e510": ("An all-inclusive phone system for up to 150 phones, no hidden extras.",
   ["Voice, video, chat, call queues and reports all included", "Works with Microsoft Teams", "Faxes arrive as emails"], "small and growing businesses"),
 "sangoma-starbox-2500": ("A phone system for up to 250 phones that records every call.",
   ["Always-on call recording for quality and disputes", "Two internet lines: if one fails, calls move to the other", "Announcements to groups of phones"], "medium businesses"),
 "sangoma-p315": ("An affordable desk phone for everyday calling.",
   [CABLE, "Call park and pickup: answer a colleague's ringing phone", MANAGE], "general office staff"),
 "sangoma-p325": ("A desk phone with one-touch buttons and a paging key.",
   [KEYS, "Make an announcement to the office at the touch of a button", "See your voicemails on screen"], "office staff and reception"),
 "sangoma-p330": ("A mid-range phone with Wi-Fi, Bluetooth and 12 one-touch buttons.",
   [WIFI, BT, KEYS], "receptionists and team leads"),
 "sangoma-p370": ("A premium phone with a 7\" touch screen, Wi-Fi and Bluetooth.",
   ["Touch screen: as easy to use as a smartphone", WIFI, BT], "executives and managers"),
 "sangoma-h20": ("A wireless headset: staff take calls up to about 100 m from the desk.",
   ["Range up to about 100 m (325 ft)", "All-day battery", NOISE], "call centre agents and busy staff"),
 "sangoma-hc120": ("A comfortable two-ear headset for long shifts on calls.",
   ["Noise-cancelling microphone: callers hear only the agent", "Protects hearing from sudden loud sounds", "Light shows when someone is on a call, so they are not interrupted"], "call centre agents"),
 "sangoma-vega-60g": ("Connects existing analog phones, lines or ISDN to a modern phone system.",
   [KEEP_ANALOG, "Fax keeps working reliably", "Fits in without rewiring"], "businesses keeping analog lines"),
 "sangoma-vega-100g": ("Connects a digital (E1) line with up to 30 calls at once to a modern system.",
   ["Keep your digital lines and numbers", "Up to 30 calls at the same time", "If the internet fails, phones can still call out"], "larger businesses with E1 lines"),
 "sangoma-vega-400g": ("Connects up to 4 digital lines with up to 120 calls at once, with failover.",
   ["Up to 120 calls at the same time", "If the hardware fails, calls pass straight through to the lines", "If the internet fails, phones can still call out"], "businesses that cannot afford downtime"),
 # ---- Fanvil desk phones ----
 "fanvil-v50p": ("A simple, low-cost desk phone for everyday calls.",
   [LINES2, "Powered by the network cable: no separate charger", "Clear HD voice on every call"], "staff with light call use"),
 "fanvil-v60p": ("An entry-level desk phone with a clear colour screen.",
   [LINES4, "Easy to read colour screen", "Clear HD voice on every call"], "general office staff"),
 "fanvil-v62g": ("A business desk phone with a larger colour screen and fast network ports.",
   [LINES4, CABLE, "Clear HD voice on every call"], "busy office staff"),
 "fanvil-v64": ("A colour-screen desk phone with Wi-Fi and Bluetooth built in.",
   [WIFI, BT, LINES4], "managers and staff who move desks"),
 "fanvil-v65": ("An executive desk phone with an adjustable screen, Wi-Fi and Bluetooth.",
   [TILT, WIFI, BT], "executives and managers"),
 "fanvil-v67": ("A flagship video phone with an adjustable touch screen.",
   ["See the person you are talking to", TILT, "Touch screen that is quick to learn"], "executives, managers and remote workers"),
 "fanvil-x3u-pro": ("An affordable colour-screen desk phone that works with a wireless headset.",
   [LINES4, HEADSET, "Clear HD voice on every call"], "general office staff"),
 "fanvil-x5u": ("A desk phone with two colour screens and lit one-touch line buttons.",
   [KEYS, LINES4, "Clear HD voice on every call"], "reception and team leaders"),
 "fanvil-x210": ("A high-volume desk phone with many one-touch buttons for colleagues.",
   [KEYS, BT, "Handles a heavy flow of calls"], "reception and switchboard staff"),
 "fanvil-x2p": ("A call centre phone designed for agents on calls all day.",
   ["Large colour screen: agents see call details at a glance", "Powered by the network cable: no separate charger", "Clear HD voice on every call"], "call centre agents"),
 "fanvil-h1": ("A compact hotel room phone with one-touch service buttons.",
   ["Guests reach reception or room service with one button", "Powered by the network cable: no separate charger", "Keeps the cost of fitting many rooms down"], "hotel rooms"),
 "fanvil-h3w": ("A Wi-Fi phone for places where running cables is difficult.",
   [WIFI, "Clear HD voice on every call", "Suits shared areas and guest rooms"], "hotels, shops and hospitals"),
}

root = pathlib.Path(__file__).resolve().parents[2]
slugs = [p["slug"] for b in ("yealink", "yeastar", "fanvil", "grandstream", "sangoma")
         for p in json.loads((root / f"app/data/products/{b}.json").read_text())]
missing = [s for s in slugs if s not in T]
extra = [s for s in T if s not in slugs]
assert not missing and not extra, (missing, extra)
out = {s: {"summary": T[s][0], "benefits": T[s][1], "for": T[s][2]} for s in slugs}
(root / "app/data/products/content.json").write_text(json.dumps(out, indent=1, ensure_ascii=False) + "\n")
print(len(out), "products written")
