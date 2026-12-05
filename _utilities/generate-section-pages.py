import json, os, html
OUT=os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'patterns') + os.sep

def p(text, cls=None):
    a = json.dumps({"className":cls}) + " " if cls else ""
    c = f' class="{cls}"' if cls else ""
    return f'<!-- wp:paragraph {a}-->\n<p{c}>{text}</p>\n<!-- /wp:paragraph -->'

def h(text, level=2, align=None):
    attrs={}
    if level!=2: attrs["level"]=level
    if align: attrs["textAlign"]=align
    a=(json.dumps(attrs)+" ") if attrs else ""
    cls="wp-block-heading"+(f" has-text-align-{align}" if align else "")
    return f'<!-- wp:heading {a}-->\n<h{level} class="{cls}">{text}</h{level}>\n<!-- /wp:heading -->'

def ul(items, cls=None):
    a = json.dumps({"className":cls})+" " if cls else ""
    c = "wp-block-list"+(f" {cls}" if cls else "")
    li="\n\n".join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in items)
    return f'<!-- wp:list {a}-->\n<ul class="{c}">{li}</ul>\n<!-- /wp:list -->'

def btn(label, url_php, cls=None):
    d={"label":label,"url":"__URL__"}
    if cls: d["buttonClass"]=cls
    return '<!-- wp:xo-dna/xo-button '+json.dumps(d, ensure_ascii=False).replace('"__URL__"','"<?php echo '+url_php+'; ?>"')+' /-->'

def actions(*buttons):
    return '<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->\n<div class="wp-block-group sage-actions">'+"\n\n".join(buttons)+'</div>\n<!-- /wp:group -->'

def img(file, alt, shape="square"):
    cls=f"sage-photo sage-photo--{shape}"
    return '<!-- wp:image {"sizeSlug":"large","className":"%s"} -->\n<figure class="wp-block-image size-large %s"><img src="<?php echo xo_sageevents_image( \'%s\' ); ?>" alt="%s"/></figure>\n<!-- /wp:image -->'%(cls,cls,file,html.escape(alt,quote=True))

def card(title, items, note=None):
    inner=h(title,3)+"\n\n"+ul(items)+("\n\n"+p(note) if note else "")
    return '<!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->\n<div class="wp-block-group sage-card">'+inner+'</div>\n<!-- /wp:group -->'

def col(content, width=None, center=True):
    attrs={}
    if center: attrs["verticalAlignment"]="center"
    if width: attrs["width"]=width
    cls="wp-block-column"+(" is-vertically-aligned-center" if center else "")
    style=f' style="flex-basis:{width}"' if width else ""
    return f'<!-- wp:column {json.dumps(attrs)} -->\n<div class="{cls}"{style}>{content}</div>\n<!-- /wp:column -->'

def cols(*c):
    return '<!-- wp:columns {"verticalAlignment":"center"} -->\n<div class="wp-block-columns are-vertically-aligned-center">'+"\n\n".join(c)+'</div>\n<!-- /wp:columns -->'

def section(content, width="xl", preset=None, anchor=None, extra="sage-band"):
    attrs={}
    if anchor: attrs["anchor"]=anchor
    attrs["width"]=width
    if preset: attrs["backgroundPreset"]=preset
    attrs["className"]=extra
    classes="wp-block-xo-dna-section xo-section alignfull"+(f" xo-section--bg-{preset} xo-section--text-auto" if preset else "")+f" {extra}"
    idattr=f' id="{anchor}"' if anchor else ""
    return f'<!-- wp:xo-dna/section {json.dumps(attrs)} -->\n<section{idattr} class="{classes}"><div class="xo-container"><div class="xo-container__inner xo-container__inner--{width}">{content}</div></div></section>\n<!-- /wp:xo-dna/section -->'

def draft(text):
    return p("Review note: "+text, "sage-draft-note")

def page(title, slug, desc, intro_eyebrow, h1, lead, sections, cta_heading, cta_text):
    out=[f"""<?php
/**
 * Title: Sage — {title} page
 * Slug: xo-sageevents/page-{slug}
 * Description: {desc}
 * Categories: theme
 * Post Types: page
 * Inserter: true
 *
 * @package XO_Sageevents
 */

$inquiry = esc_url( home_url( '/catering-inquiry/' ) );
?>"""]
    jump=ul([f'<a href="#{s["anchor"]}">{s["h2"]}</a>' for s in sections],"sage-jump")
    out.append(section(p(intro_eyebrow,"sage-eyebrow")+"\n\n"+h(h1,1)+"\n\n"+p(lead,"sage-lead sage-measure")+"\n\n"+jump, preset="cream"))
    presets=[None,"leaf"]
    for i,s in enumerate(sections):
        text=h(s["h2"])
        if s.get("subhead"): text+="\n\n"+p(s["subhead"],"subhead")
        for para in s["body"]: text+="\n\n"+p(para)
        if s.get("note"): text+="\n\n"+draft(s["note"])
        text+="\n\n"+actions(btn(s.get("button","Start your inquiry"),"$inquiry"))
        if s.get("image"):
            side=col(img(*s["image"]),"44%")
        else:
            side=col(card(s["card_title"],s["card"]),"44%")
        main=col(text,"56%")
        pair=(main,side) if i%2==0 else (side,main)
        out.append(section(cols(*pair), preset=presets[i%2], anchor=s["anchor"]))
    out.append(section(h(cta_heading,2,"center")+"\n\n"+'<!-- wp:paragraph {"align":"center"} -->\n<p class="has-text-align-center">'+cta_text+'</p>\n<!-- /wp:paragraph -->'+"\n\n"+'<!-- wp:xo-dna/xo-button {"label":"Start your inquiry","url":"<?php echo $inquiry; ?>","alignment":"center"} /-->', width="ml", preset="sage"))
    open(OUT+f"page-{slug}.php","w").write("\n\n".join(out)+"\n")
    print("wrote",slug)

page("Menus","menus","Menus page: Classic, Cordial bar catering, By the Box, Thanksgiving and December holiday catering, each its own section.",
 "Menus","Menus for every kind of gathering",
 "Seasonal menus built from fresh, mostly organic ingredients, and adapted to every guest’s needs. Start with a menu below, then tell us about your event and we’ll shape it around you.",
 [
  dict(anchor="classic",h2="Classic",body=[
   "Our full catering menu, written around the season and served the way you want it: passed appetizers, platters and boards, plated courses, family-style dinners, buffets and dessert.",
   "Every menu can be made gluten-free, dairy-free, vegan, vegetarian or Paleo, and dishes are labeled so guests know what they can eat."],
   card_title="From Sage menus",card=["Roasted leg of lamb with mint pistachio pesto","Tomato balsamic braised short ribs","Walnut-crusted mahi with cilantro sunflower seed pesto","Seared duck breast with cherry balsamic glaze","Coffee-rubbed pork tenderloin","Banana bread French toast for brunch"],
   note="Dishes come from past Sage menus. Confirm categories, pricing guidance and minimums."),
  dict(anchor="cordial",h2="Cordial",subhead="Bar Catering",body=[
   "Bar service to pour alongside your menu, from mocktails and mixers to beer and wine or a full liquor package, with seasonal cocktails and spirit-free drinks so every guest can join the toast."],
   image=("passed-bites.webp","Small bites on spoons, ready to pass with drinks"),
   note="Confirm liquor licensing, bartender staffing and package pricing before launch.",button="Ask about bar service"),
  dict(anchor="by-the-box",h2="By the Box",body=[
   "Drop-off catering, packed and ready to serve. Seasonal boxes of platters, salads and sweets for office lunches, meetings, boating days and casual gatherings, with no staff needed.",
   "Boxes can be built for gluten-free, dairy-free, vegan or allergy-aware guests."],
   card_title="Box favorites",card=["Organic chicken, avocado and bacon club","Roasted turkey Cobb salad with avocado vinaigrette","Roasted turkey, dried fruit, nut and seed salad with fig vinaigrette","Quiche of the day with fresh fruit","Fresh-baked muffins and lemon poppy scones"],
   note="Box examples come from Sage’s past café menus. Confirm box options, minimum order, lead time and delivery area.",button="Order By the Box"),
  dict(anchor="thanksgiving",h2="Thanksgiving Catering",body=[
   "A Thanksgiving dinner made by us and served at your table, with gluten-free, dairy-free and allergy-aware versions so everyone shares the same meal.",
   "Past Sage holiday menus have included roasted turkey with a cranberry and rosemary glaze, Paleo stuffing, whipped parsnips, scalloped sweet potatoes, organic green beans and roasted pork loin with apple chutney."],
   image=("roasted-vegetables.webp","Roasted seasonal vegetables"),
   note="Confirm this year’s Thanksgiving menu, ordering deadline and pickup or delivery."),
  dict(anchor="december-holiday",h2="December Holiday Catering",body=[
   "Holiday parties at home or the office, from cocktail-hour bites and grazing boards to a seated dinner, plus holiday boxes for smaller gatherings.",
   "Think seared duck breast with cherry balsamic glaze, turkey saltimbocca wrapped in prosciutto, and roasted pork loin with apple chutney."],
   card_title="Holiday options",card=["Office and team parties","Open houses and cocktail parties","Seated holiday dinners","Holiday boxes for smaller gatherings"],
   note="Confirm the December menu, booking deadline and holiday availability."),
 ],
 "Not sure which menu fits?","Tell us about your event and we’ll suggest a menu, a service style and a budget that work for your guests.")

page("Meal Plans","meal-plans","Meal Plans page: Gluten Free / Dairy Free, Paleo, and medically restrictive, allergen-specific custom meal plans.",
 "Meal Plans","Meal plans built around how you eat",
 "Chef Amber has cooked gluten-free, dairy-free and Paleo menus for years, including weekly programs for gyms and companies across Southwest Florida. Meal plans bring that same care to you.",
 [
  dict(anchor="gluten-free-dairy-free",h2="Gluten Free / Dairy Free",body=[
   "Full-flavored meals without gluten or dairy, cooked from fresh, seasonal ingredients and first-pressed oils. Breakfast, lunch and dinner, with nothing that tastes like a substitute.",
   "From past Sage menus: walnut-crusted mahi with cilantro sunflower seed pesto, vegetable eggs Benedict, turkey and zucchini noodle pad Thai, and grass-fed beef meatloaf with parsnip mash."],
   image=("seasonal-vegetables.webp","Roasted vegetables with microgreens"),
   note="Confirm how meal plans are ordered, prepared and handed off (pickup, delivery or in-home chef)."),
  dict(anchor="paleo",h2="Paleo",body=[
   "Paleo plans built on quality proteins, vegetables and healthy fats: organic chicken, grass-fed beef, wild seafood and cage-free eggs, with no grains, dairy or refined sugar."],
   card_title="A Paleo week might include",card=["Plantain pancakes with bacon and fresh fruit","Mojo pulled pork lettuce cups with jicama and apple slaw","Teriyaki turkey stir fry with sesame cauli-rice","Tomato balsamic braised short ribs with sweet potato hash","Roasted leg of lamb with mint pistachio pesto"],
   note="Dishes come from Sage’s 2015–2017 weekly Paleo menus; confirm they are still current."),
  dict(anchor="medically-restrictive",h2="Medically Restrictive, Allergen Specific Custom Meal Plans",body=[
   "For food allergies, intolerances and medically restricted diets, we plan each menu around your list of ingredients to avoid and, where you have one, your doctor’s or dietitian’s guidance.",
   "Every plan starts with a conversation about what you need, what you love to eat and what has to stay off the plate."],
   image=("tuna-salad.webp","Seared tuna salad with fresh vegetables"),
   note="Confirm what the kitchen can and cannot guarantee (shared equipment, cross-contact) before publishing.",button="Talk with Chef Amber"),
 ],
 "Let’s plan your meals","Tell us about your diet, your schedule and the foods you love, and we’ll design a plan around them.")

page("Experiences","experiences","Experiences page: weddings, funerals, private dining and small intimate gatherings, each its own section.",
 "Experiences","Food for the moments that matter",
 "From a wedding for two hundred to dinner for eight at home, we plan the menu, the service and the details so you can be present with your guests.",
 [
  dict(anchor="weddings",h2="Weddings",body=[
   "Plated, family-style or buffet dinners, cocktail-hour bites, late-night snacks and the brunch the next morning. We plan the menu with you, cook for every guest’s diet and staff the day so it runs on time.",
   "Ask about bar service, rentals, wedding planning help and wedding officiants."],
   image=("plated-filet.webp","Plated beef filet for a wedding dinner"),
   note="Confirm the wedding process (proposal, tasting, timeline) and any pricing guidance."),
  dict(anchor="funerals",h2="Funerals",body=[
   "When a family is grieving, a shared meal helps people gather. We handle the food and the details with care, from a small luncheon at home to a larger reception after a service, often on short notice."],
   card_title="We can help with",card=["Luncheons and receptions after a service","Food delivered to the family’s home","Menus for every guest’s diet","Setup, serving and cleanup"],
   note="Confirm the shortest notice Sage can accommodate.",button="Contact us"),
  dict(anchor="private-dining",h2="Private Dining Cheffing",body=[
   "Sage Events began as a private chef service, and it is still one of our favorite ways to cook. Chef Amber plans a menu around your guests, cooks in your kitchen or ours and serves a multi-course dinner at your table.",
   "Private dinner parties start at $750."],
   image=("chef-amber.webp","Chef Amber Phillips"),
   note="Confirm what the $750 minimum includes."),
  dict(anchor="intimate-gatherings",h2="Small Intimate Gatherings",body=[
   "Birthdays, anniversaries, showers, rehearsal dinners and family visits. Host at home, at a vacation rental or at the Sage Supper Club, which seats up to 32 guests."],
   card_title="Ways to host",card=["A private chef dinner at home","Family-style platters for the table","Passed bites and a small bar","Dinner at the Sage Supper Club"]),
 ],
 "Tell us about your occasion","Share the date, the guest count and anything we should know, and we’ll take it from there.")
